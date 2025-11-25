###########################################################################################
# TO IMPLEMENT: STATISTICAL MINIMUM SHOULD BE APPLIED FOR BOTH ADOPTED AND UNADOPTED DATA #
###########################################################################################

import os
import pandas as pd
import numpy as np
from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import RobustScaler, OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.metrics import classification_report, confusion_matrix, roc_auc_score
from datetime import datetime, timedelta
from sqlalchemy import create_engine
import warnings

# Suppress warnings for cleaner log output
warnings.filterwarnings('ignore')

# --- CONFIGURATION (Reusing the original structure) ---
# Import configuration
try:
    # NOTE: Assuming 'config.py' with DB_CONFIG exists in the environment
    from config import DB_CONFIG
except ImportError:
    print("WARNING: config.py not found. Using placeholder DB_CONFIG.")
    DB_CONFIG = {
        'dialect': 'sqlite', 
        'driver': '', 
        'username': '', 
        'password': '', 
        'host': '', 
        'database': 'test_db.sqlite'
    }

# Laravel project root relative to this script
PROJECT_ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), "../../"))
CHARTS_DIR = os.path.join(PROJECT_ROOT, "scripts", "ml", "charts") 

print("=== ENHANCED FEATURED PETS ML SCRIPT (NO TABULATE) ===")
print(f"Started at: {datetime.now()}")

# --- DATABASE CONNECTION ---
if DB_CONFIG['dialect'] == 'sqlite':
    db_connection_string = f"{DB_CONFIG['dialect']}:///{DB_CONFIG['database']}"
    if DB_CONFIG['database'] == 'test_db.sqlite' and not os.path.exists(DB_CONFIG['database']):
        open(DB_CONFIG['database'], 'a').close()
else:
    db_connection_string = (
        f"{DB_CONFIG['dialect']}+{DB_CONFIG['driver']}://"
        f"{DB_CONFIG['username']}:{DB_CONFIG['password']}@"
        f"{DB_CONFIG['host']}/{DB_CONFIG['database']}"
    )

db_connection = create_engine(db_connection_string)

# --- CONSTANTS ---
ESTIMATED_PREDICTORS_COUNT = 6
SAMPLES_PER_PREDICTOR = 10
STATISTICAL_MINIMUM = ESTIMATED_PREDICTORS_COUNT * SAMPLES_PER_PREDICTOR
TRAINING_WINDOW_MONTHS = 6

# =========================================================
# HELPER FUNCTIONS
# =========================================================
def convert_to_months(age, unit):
    if unit == 'weeks':
        return age / 4
    elif unit == 'years':
        return age * 12
    return age

def fetch_adopted_pets(window_months=6):
    """
    Fetches only adopted pets within the given window for OVERVIEW only.
    """
    cutoff_date = datetime.now() - timedelta(days=30 * window_months)
    query = f"""
        SELECT DISTINCT p.id, p.age, p.age_unit, p.sex, p.species,
                a.status, a.updated_at as adoption_date, a.transaction_number
        FROM pets p
        JOIN adoption_applications a ON p.id = a.pet_id
        WHERE a.status = 'picked up'
        AND a.updated_at >= '{cutoff_date.strftime('%Y-%m-%d')}'
    """
    df = pd.read_sql(query, db_connection)
    return df.drop_duplicates(subset=['id'])

def fetch_training_data(window_months=6):
    """
    Fetches historical pets created within the window and assigns 
    an adoption status (1=Adopted, 0=Not Adopted/Stalled) for ML training.
    """
    creation_cutoff_date = datetime.now() - timedelta(days=30 * window_months)

    # 1. Fetch all pets created in the window
    all_pets_query = f"""
        SELECT p.id, p.age, p.age_unit, p.sex, p.species, p.created_at
        FROM pets p
        WHERE p.created_at >= '{creation_cutoff_date.strftime('%Y-%m-%d')}'
    """
    df_cohort = pd.read_sql(all_pets_query, db_connection)

    # 2. Fetch adoption status for these pets
    adoption_status_query = f"""
        SELECT pet_id, status
        FROM adoption_applications
        WHERE pet_id IN ({', '.join(map(str, df_cohort['id'].tolist())) if not df_cohort.empty else '0'})
        AND status = 'picked up'
    """
    df_adopted = pd.read_sql(adoption_status_query, db_connection).drop_duplicates(subset=['pet_id'])

    # 3. Create the target variable: 1 if adopted (picked up), 0 otherwise
    df_cohort['was_adopted'] = df_cohort['id'].isin(df_adopted['pet_id']).astype(int)
    
    # 4. Filter out any pets currently in an active adoption process from the training data
    active_adoption_query = """
        SELECT DISTINCT pet_id
        FROM adoption_applications
        WHERE status IN ('to be scheduled', 'adoption on-going')
    """
    df_active = pd.read_sql(active_adoption_query, db_connection)
    
    df_cohort_final = df_cohort[~df_cohort['id'].isin(df_active['pet_id'])]
    
    return df_cohort_final.drop_duplicates(subset=['id'])


# =========================================================
# LOGGING FUNCTIONS (Using df.to_string() instead of df.to_markdown())
# =========================================================

def log_data_overview(available_pets, adopted_pets, training_data):
    """Logs a textual summary of the input data."""
    print("\n--- DATA OVERVIEW LOG ---")
    
    # Summary Stats
    summary_stats = pd.DataFrame({
        'Available Pets': [
            len(available_pets),
            f"{available_pets['age_months'].mean():.1f}",
            f"{available_pets['age_months'].median():.1f}",
            f"{available_pets['age_months'].std():.1f}"
        ],
        'Adopted Pets (Plotting)': [
            len(adopted_pets),
            f"{adopted_pets['age_months'].mean():.1f}" if len(adopted_pets) > 0 else "N/A",
            f"{adopted_pets['age_months'].median():.1f}" if len(adopted_pets) > 0 else "N/A",
            f"{adopted_pets['age_months'].std():.1f}" if len(adopted_pets) > 0 else "N/A"
        ]
    }, index=['Count', 'Mean Age (m)', 'Median Age (m)', 'Std Dev Age (m)'])
    print("\n[SUMMARY STATISTICS]")
    print(summary_stats.to_string())
    
    # Training Data Breakdown
    adopted_count = training_data['was_adopted'].sum()
    unadopted_count = len(training_data) - adopted_count
    
    print("\n[TRAINING COHORT STATUS]")
    print(f"Total Historical Pets: {len(training_data)}")
    print(f"Adopted (Label 1):   {adopted_count} ({adopted_count/len(training_data)*100:.1f}%)")
    print(f"Unadopted (Label 0): {unadopted_count} ({unadopted_count/len(training_data)*100:.1f}%)")

    # Species and Sex Distribution
    print("\n[SPECIES DISTRIBUTION]")
    species_all = pd.concat([available_pets['species'].value_counts().rename('Available'),
                             training_data['species'].value_counts().rename('Training Cohort')], axis=1).fillna(0).astype(int)
    print(species_all.to_string())

    print("\n[SEX DISTRIBUTION]")
    sex_all = pd.concat([available_pets['sex'].value_counts().rename('Available'),
                         training_data['sex'].value_counts().rename('Training Cohort')], axis=1).fillna(0).astype(int)
    print(sex_all.to_string())
    print("-" * 25)

def log_ml_performance(model, X, y):
    """Logs textual reports of model performance and feature coefficients."""
    print("\n--- ML MODEL PERFORMANCE LOG ---")

    y_pred = model.predict(X)
    y_proba = model.predict_proba(X)[:, 1]
    auc_score = roc_auc_score(y, y_proba)
    
    print(f"ROC AUC Score (Training Data): {auc_score:.4f}")
    
    print("\n[CLASSIFICATION REPORT]")
    # Generate and print classification report
    report_dict = classification_report(y, y_pred, target_names=['0 (Unadopted)', '1 (Adopted)'], output_dict=True)
    report_df = pd.DataFrame(report_dict).transpose().round(4)
    print(report_df.to_string())
    
    print("\n[FEATURE IMPORTANCE (Logistic Regression Coefficients)]")
    if hasattr(model.named_steps['classifier'], 'coef_'):
        # Extract feature names
        ohe_feature_names = model.named_steps['preprocessor'].named_transformers_['cat'].get_feature_names_out(['sex', 'species'])
        numerical_feature_names = ['log_age_months']
        feature_names = np.concatenate([numerical_feature_names, ohe_feature_names])
        
        # Extract coefficients
        coef = model.named_steps['classifier'].coef_[0]
        fi = pd.DataFrame({'Feature': feature_names, 'Coefficient': coef}).sort_values('Coefficient', ascending=False)
        
        # Log interpretation guide
        print("> Interpretation: Positive coefficients increase the P(Adoption) estimate.")
        print("> Negative coefficients decrease the P(Adoption) estimate.")
        print(fi.to_string(index=False))
    print("-" * 25)

def log_featured_pets_analysis(featured_pets_data, available_pets, strategy_used):
    """Logs a summary of the featured pet selection."""
    print(f"\n--- FEATURED PETS SELECTION LOG ({strategy_used}) ---")

    if featured_pets_data.empty:
        print("RESULT: No pets were selected for featuring.")
        return

    featured_with_details = featured_pets_data.merge(
        available_pets[['id', 'age_months', 'species', 'sex']],
        left_on='pet_id', right_on='id', how='left'
    ).drop(columns=['id'])
    
    print(f"Total Pets Selected: {len(featured_pets_data)}")
    
    if strategy_used == "Machine Learning (Lowest Probability)":
        min_p = featured_pets_data['adoption_probability'].min()
        max_p = featured_pets_data['adoption_probability'].max()
        print(f"P(Adoption) Range: {min_p:.4f} to {max_p:.4f}")

    # Top 10 Featured Pets
    print("\n[TOP 10 FEATURED PETS (Lowest P(Adoption) or Oldest)]")
    
    # Sort by probability (ascending) or age (descending)
    if strategy_used == "Fallback (Oldest Pets)":
         top_pets = featured_with_details.sort_values('age_months', ascending=False).head(10)
         columns = ['pet_id', 'age_months', 'species', 'sex']
         table_df = top_pets[columns].rename(columns={'age_months': 'Age (m)'})
    else: # ML Strategy
        top_pets = featured_with_details.sort_values('adoption_probability', ascending=True).head(10)
        columns = ['pet_id', 'adoption_probability', 'age_months', 'species', 'sex']
        table_df = top_pets[columns].rename(columns={'adoption_probability': 'P(Adoption)', 'age_months': 'Age (m)'})
        table_df['P(Adoption)'] = table_df['P(Adoption)'].apply(lambda x: f"{x:.4f}")

    print(table_df.to_string(index=False))

    # Distribution of Featured Pets
    print("\n[FEATURED PETS DISTRIBUTION]")
    print("Species:")
    print(featured_with_details['species'].value_counts().to_string())
    print("Sex:")
    print(featured_with_details['sex'].value_counts().to_string())
    print("-" * 25)

# =========================================================
# MAIN LOGIC 
# =========================================================
print("\n1. CLEARING EXISTING FEATURED PETS...")
with db_connection.begin() as conn:
    conn.exec_driver_sql("DELETE FROM featured_pets") 
print("SUCCESS: Cleared featured_pets table")

# --- STEP 2: Fetching the CURRENT pool of pets to be PREDICTED ---
print("\n2. FETCHING AVAILABLE PETS (Prediction Set)...")
available_query = """
    SELECT p.*
    FROM pets p
    WHERE p.archived_at IS NULL
    AND p.id NOT IN (
        SELECT DISTINCT pet_id FROM adoption_applications
        WHERE status IN ('to be scheduled', 'adoption on-going', 'picked up')
    )
"""
available_pets = pd.read_sql(available_query, db_connection)
print(f"SUCCESS: Found {len(available_pets)} available pets for prediction.")

# --- STEP 3: Fetching the HISTORICAL pool for ML TRAINING ---
print(f"\n3. FETCHING TRAINING DATA ({TRAINING_WINDOW_MONTHS}-Month Historical Cohort)...")
training_data = fetch_training_data(TRAINING_WINDOW_MONTHS)

# --- STEP 4: Fetching the ADOPTED pool for OVERVIEW PLOTS ONLY ---
adopted_pets = fetch_adopted_pets(TRAINING_WINDOW_MONTHS)
# Print the count from this separate fetch just for clarity in the log
print(f"Found {len(adopted_pets)} recently adopted pets for overview.")

# --- STEP 5: Data Preparation for all sets ---
print("\n4. PREPARING DATA (Age Conversion)...")
for df in [available_pets, adopted_pets, training_data]:
    if not df.empty:
        df['age_months'] = df.apply(lambda x: convert_to_months(x['age'], x['age_unit']), axis=1)
        df['age_months'] = df['age_months'].clip(lower=0.25)

# --- STEP 6: LOG Data Overview ---
log_data_overview(available_pets, adopted_pets, training_data)

# --- STEP 7: Statistical Check and Strategy Selection ---
sex_count = len(pd.unique(pd.concat([available_pets['sex'], training_data['sex']])))
species_count = len(pd.unique(pd.concat([available_pets['species'], training_data['species']])))
actual_predictors_count = 1 + sex_count + species_count
actual_statistical_minimum = actual_predictors_count * SAMPLES_PER_PREDICTOR
adopted_count_in_training = training_data['was_adopted'].sum()

if adopted_count_in_training < actual_statistical_minimum:
    print(f"\n7. USING FALLBACK STRATEGY (Adopted Count={adopted_count_in_training} < Minimum={actual_statistical_minimum})...")
    
    age_threshold = available_pets['age_months'].quantile(0.75)
    featured_pets_selection = available_pets[available_pets['age_months'] >= age_threshold].copy()
    
    featured_pets_data = pd.DataFrame({
        'pet_id': featured_pets_selection['id'],
        'adoption_probability': 0.1 
    })
    strategy_used = "Fallback (Oldest Pets)"
    
else:
    print(f"\n7. USING MACHINE LEARNING STRATEGY (Adopted Count={adopted_count_in_training} >= Minimum={actual_statistical_minimum})...")
    
    training_data['log_age_months'] = np.log1p(training_data['age_months'])
    available_pets['log_age_months'] = np.log1p(available_pets['age_months'])
    
    features = ['log_age_months', 'sex', 'species']
    X_train = training_data[features]
    y_train = training_data['was_adopted']

    preprocessor = ColumnTransformer([
        ('num', RobustScaler(), ['log_age_months']),
        ('cat', OneHotEncoder(handle_unknown='ignore'), ['sex', 'species'])
    ])

    model = Pipeline([
        ('preprocessor', preprocessor),
        ('classifier', LogisticRegression(max_iter=1000, random_state=42))
    ])
    
    model.fit(X_train, y_train)
    print("SUCCESS: Model trained on historical cohort.")
    
    # --- STEP 8: LOG ML Performance ---
    log_ml_performance(model, X_train, y_train)

    available_pets['adoption_probability'] = model.predict_proba(available_pets[features])[:, 1]
    
    # Selection Strategy: Feature the pets with the LOWEST predicted adoption probability 
    prob_threshold = available_pets['adoption_probability'].quantile(0.25)
    featured_pets_selection = available_pets[available_pets['adoption_probability'] <= prob_threshold]
    
    featured_pets_data = featured_pets_selection[['id', 'adoption_probability']].rename(columns={'id': 'pet_id'})
    strategy_used = "Machine Learning (Lowest Probability)"

# --- STEP 9: LOG Featured Pets Analysis ---
log_featured_pets_analysis(featured_pets_data, available_pets, strategy_used)

print("\n10. SAVING FEATURED PETS TO DATABASE...")
if not featured_pets_data.empty:
    featured_pets_data.to_sql('featured_pets', db_connection, if_exists='append', index=False)
    print(f"SUCCESS: Saved {len(featured_pets_data)} pets to featured_pets table.")
else:
    print("WARNING: No pets selected for featuring. featured_pets table remains empty.")

print(f"\nSCRIPT COMPLETED SUCCESSFULLY at {datetime.now()}")