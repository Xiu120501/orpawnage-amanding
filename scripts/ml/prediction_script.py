import os
import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns
from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import RobustScaler, OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.metrics import classification_report, confusion_matrix, roc_auc_score, roc_curve
from datetime import datetime, timedelta
from sqlalchemy import create_engine
import warnings
warnings.filterwarnings('ignore')

# Import configuration
from config import DB_CONFIG

# =========================================================
# CONFIGURATION
# =========================================================
# Laravel project root relative to this script
PROJECT_ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), "../../"))
CHARTS_DIR = os.path.join(PROJECT_ROOT, "scripts", "ml", "charts")
os.makedirs(CHARTS_DIR, exist_ok=True)

print("=== ENHANCED FEATURED PETS ML SCRIPT WITH IMPROVED VISUALIZATIONS ===")
print(f"Started at: {datetime.now()}")

# Plot style
plt.style.use('seaborn-v0_8')
sns.set_palette("husl")
plt.rcParams['figure.figsize'] = (12, 8)

# =========================================================
# DATABASE CONNECTION
# =========================================================
db_connection_string = (
    f"{DB_CONFIG['dialect']}+{DB_CONFIG['driver']}://"
    f"{DB_CONFIG['username']}:{DB_CONFIG['password']}@"
    f"{DB_CONFIG['host']}/{DB_CONFIG['database']}"
)
db_connection = create_engine(db_connection_string)

# =========================================================
# CONSTANTS
# =========================================================
ESTIMATED_PREDICTORS_COUNT = 6
SAMPLES_PER_PREDICTOR = 10
STATISTICAL_MINIMUM = ESTIMATED_PREDICTORS_COUNT * SAMPLES_PER_PREDICTOR
TRAINING_WINDOW_MONTHS = 6
FEATURE_PERCENTAGE = 0.25  # Feature exactly 25% of available pets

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
    Fetch adopted pets including soft-deleted/trashed applications.
    This includes all 'picked up' applications regardless of deletion status.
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

def get_feature_names_from_preprocessor(preprocessor, numeric_features, categorical_features):
    """Extract feature names from the preprocessor pipeline"""
    feature_names = []
    feature_names.extend(numeric_features)
    
    for name, transformer, cols in preprocessor.transformers_:
        if name == 'cat':
            ohe = transformer
            try:
                ohe_feature_names = ohe.get_feature_names_out(cols)
            except Exception:
                ohe_feature_names = ohe.get_feature_names(cols)
            feature_names.extend(list(ohe_feature_names))
    return feature_names

# =========================================================
# IMPROVED PLOTTING FUNCTIONS (Adapted from mlr_colab.py)
# =========================================================

def create_adopted_pets_profile(adopted_pets):
    """Create comprehensive profile of adopted pets"""
    if len(adopted_pets) == 0:
        print("No adopted data available for plotting.")
        return
    
    fig, axes = plt.subplots(1, 3, figsize=(16, 5))
    date_str = datetime.now().strftime("%Y-%m-%d")
    fig.suptitle(f'Adopted Pets Profile (Last {TRAINING_WINDOW_MONTHS} Months)\nDate: {date_str}', 
                 fontsize=16, fontweight='bold', y=1.02)
    
    # Species distribution
    species_counts = adopted_pets['species'].value_counts()
    axes[0].barh(species_counts.index, species_counts.values, edgecolor='black', color='skyblue')
    axes[0].set_xlabel('Number of Adoptions')
    axes[0].set_title('Species Distribution')
    axes[0].grid(True, alpha=0.3, axis='x')
    
    # Sex distribution
    sex_counts = adopted_pets['sex'].value_counts()
    axes[1].bar(sex_counts.index, sex_counts.values, edgecolor='black', color='lightcoral')
    axes[1].set_ylabel('Number of Adoptions')
    axes[1].set_title('Sex Distribution')
    axes[1].grid(True, alpha=0.3, axis='y')
    
    # Age distribution
    age_data = adopted_pets['age_months'].dropna()
    axes[2].hist(age_data, bins=20, edgecolor='black', color='lightgreen')
    if len(age_data) > 0:
        median_age = age_data.median()
        axes[2].axvline(median_age, color='red', linestyle='--', linewidth=2, 
                       label=f'Median: {median_age:.1f} months')
        axes[2].legend()
    axes[2].set_xlabel('Age (Months)')
    axes[2].set_ylabel('Frequency')
    axes[2].set_title('Age Distribution')
    axes[2].grid(True, alpha=0.3)
    
    plt.tight_layout()
    filepath = os.path.join(CHARTS_DIR, "adopted_pets_profile.png")
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved: {filepath}")


def create_distribution_comparison(available_pets, adopted_pets):
    """Create side-by-side comparison of available vs adopted pets"""
    fig, axes = plt.subplots(2, 2, figsize=(14, 10))
    date_str = datetime.now().strftime("%Y-%m-%d")
    fig.suptitle(f'Available vs Adopted Pets Comparison\nDate: {date_str}', 
                 fontsize=16, fontweight='bold', y=0.995)
    
    # Age distribution boxplot
    axes[0, 0].boxplot([adopted_pets['age_months'].dropna(), available_pets['age_months'].dropna()], 
                       labels=['Adopted', 'Available'], patch_artist=True,
                       boxprops=dict(facecolor='lightblue'),
                       medianprops=dict(color='red', linewidth=2))
    axes[0, 0].set_ylabel('Age (Months)')
    axes[0, 0].set_title('Age Distribution Comparison')
    axes[0, 0].grid(True, alpha=0.3, axis='y')
    
    # Species distribution
    df_combined = pd.concat([
        adopted_pets[['species']].assign(Status='Adopted'),
        available_pets[['species']].assign(Status='Available')
    ], ignore_index=True)
    species_data = df_combined.groupby(['species', 'Status']).size().unstack(fill_value=0)
    species_data.plot(kind='bar', ax=axes[0, 1], color=['salmon', 'skyblue'], edgecolor='black')
    axes[0, 1].set_title('Species Distribution')
    axes[0, 1].set_ylabel('Count')
    axes[0, 1].set_xlabel('Species')
    axes[0, 1].legend(title='Status')
    axes[0, 1].grid(True, alpha=0.3, axis='y')
    
    # Sex distribution
    df_combined2 = pd.concat([
        adopted_pets[['sex']].assign(Status='Adopted'),
        available_pets[['sex']].assign(Status='Available')
    ], ignore_index=True)
    sex_data = df_combined2.groupby(['sex', 'Status']).size().unstack(fill_value=0)
    sex_data.plot(kind='bar', ax=axes[1, 0], color=['salmon', 'skyblue'], edgecolor='black')
    axes[1, 0].set_title('Sex Distribution')
    axes[1, 0].set_ylabel('Count')
    axes[1, 0].set_xlabel('Sex')
    axes[1, 0].legend(title='Status')
    axes[1, 0].grid(True, alpha=0.3, axis='y')
    
    # Summary statistics table
    axes[1, 1].axis('off')
    summary_data = [
        ['Metric', 'Adopted', 'Available'],
        ['Total Count', len(adopted_pets), len(available_pets)],
        ['Median Age (mo)', f"{adopted_pets['age_months'].median():.1f}", 
         f"{available_pets['age_months'].median():.1f}"],
        ['Mean Age (mo)', f"{adopted_pets['age_months'].mean():.1f}", 
         f"{available_pets['age_months'].mean():.1f}"],
        ['Std Dev Age', f"{adopted_pets['age_months'].std():.1f}", 
         f"{available_pets['age_months'].std():.1f}"]
    ]
    table = axes[1, 1].table(cellText=summary_data, loc='center', cellLoc='center')
    table.scale(1, 2)
    table.auto_set_font_size(False)
    table.set_fontsize(10)
    
    # Style the header row
    for i in range(3):
        table[(0, i)].set_facecolor('#4CAF50')
        table[(0, i)].set_text_props(weight='bold', color='white')
    
    plt.tight_layout()
    filepath = os.path.join(CHARTS_DIR, "distribution_comparison.png")
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved: {filepath}")


def create_ml_performance_plots(model, X, y):
    """Create comprehensive ML model performance visualizations"""
    fig, axes = plt.subplots(2, 2, figsize=(15, 12))
    date_str = datetime.now().strftime("%Y-%m-%d")
    fig.suptitle(f'Machine Learning Model Performance\nDate: {date_str}', 
                 fontsize=16, fontweight='bold')

    # ROC Curve
    y_proba = model.predict_proba(X)[:, 1]
    fpr, tpr, _ = roc_curve(y, y_proba)
    auc_score = roc_auc_score(y, y_proba)
    axes[0, 0].plot(fpr, tpr, label=f"AUC={auc_score:.3f}", color="darkorange", linewidth=2)
    axes[0, 0].plot([0, 1], [0, 1], linestyle="--", color='gray')
    axes[0, 0].set_xlabel('False Positive Rate')
    axes[0, 0].set_ylabel('True Positive Rate')
    axes[0, 0].set_title("ROC Curve")
    axes[0, 0].legend()
    axes[0, 0].grid(True, alpha=0.3)

    # Predicted probability distribution
    y_pred_proba = model.predict_proba(X)[:, 1]
    axes[0, 1].hist(y_pred_proba[y == 0], bins=30, alpha=0.7, label='Available', 
                    color='skyblue', edgecolor='black')
    axes[0, 1].hist(y_pred_proba[y == 1], bins=30, alpha=0.7, label='Adopted', 
                    color='salmon', edgecolor='black')
    axes[0, 1].set_xlabel('Predicted Probability')
    axes[0, 1].set_ylabel('Frequency')
    axes[0, 1].set_title('Predicted Probability Distribution')
    axes[0, 1].legend()
    axes[0, 1].grid(True, alpha=0.3)

    # Confusion matrix
    cm = confusion_matrix(y, model.predict(X))
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', ax=axes[1, 0], 
                cbar_kws={'label': 'Count'})
    axes[1, 0].set_xlabel('Predicted')
    axes[1, 0].set_ylabel('Actual')
    axes[1, 0].set_title('Confusion Matrix')

    # Feature coefficients (if available)
    if hasattr(model.named_steps['classifier'], 'coef_'):
        feature_names = model.named_steps['preprocessor'].get_feature_names_out()
        coef = model.named_steps['classifier'].coef_[0]
        fi = pd.DataFrame({'Feature': feature_names, 'Coef': coef}).sort_values('Coef')
        
        colors = ['#27ae60' if x > 0 else '#e74c3c' for x in fi['Coef']]
        axes[1, 1].barh(fi['Feature'], fi['Coef'], color=colors, edgecolor='black')
        axes[1, 1].axvline(0, color='black', linewidth=1)
        axes[1, 1].set_xlabel('Coefficient Value')
        axes[1, 1].set_title('Feature Coefficients')
        axes[1, 1].grid(True, alpha=0.3, axis='x')

    plt.tight_layout()
    filepath = os.path.join(CHARTS_DIR, "ml_performance.png")
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved: {filepath}")


def create_featured_pets_analysis(featured_pets_data, available_pets, strategy_used, N=15):
    """Create detailed analysis of featured pets selection"""
    if len(featured_pets_data) == 0:
        print("No featured pets to visualize.")
        return
    
    featured_with_details = featured_pets_data.merge(
        available_pets[['id', 'age_months', 'species', 'sex']],
        left_on='pet_id', right_on='id', how='left'
    )
    
    fig, axes = plt.subplots(2, 2, figsize=(15, 12))
    date_str = datetime.now().strftime("%Y-%m-%d")
    fig.suptitle(f'Featured Pets Analysis - {strategy_used}\nDate: {date_str}', 
                 fontsize=16, fontweight='bold')

    # Adoption probability distribution
    axes[0, 0].hist(featured_pets_data['adoption_probability'], bins=20, 
                    color='lightcoral', edgecolor='black')
    axes[0, 0].set_xlabel('Adoption Probability')
    axes[0, 0].set_ylabel('Frequency')
    axes[0, 0].set_title('Adoption Probability Distribution (Featured Pets)')
    axes[0, 0].grid(True, alpha=0.3)

    # Species distribution pie chart
    species_counts = featured_with_details['species'].value_counts()
    axes[0, 1].pie(species_counts, labels=species_counts.index, autopct='%1.1f%%',
                   startangle=90, colors=sns.color_palette("husl", len(species_counts)))
    axes[0, 1].set_title('Species Distribution (Featured Pets)')

    # Age distribution comparison
    axes[1, 0].hist(available_pets['age_months'], bins=30, alpha=0.5, label='All Available', 
                    color='skyblue', edgecolor='black', density=True)
    axes[1, 0].hist(featured_with_details['age_months'], bins=20, alpha=0.7, label='Featured', 
                    color='red', edgecolor='black', density=True)
    axes[1, 0].set_xlabel('Age (Months)')
    axes[1, 0].set_ylabel('Density')
    axes[1, 0].legend()
    axes[1, 0].set_title('Age Distribution: All Available vs Featured')
    axes[1, 0].grid(True, alpha=0.3)

    # Top N featured pets table
    top_pets = featured_with_details.nsmallest(N, 'adoption_probability')[
        ['pet_id', 'adoption_probability', 'age_months', 'species', 'sex']
    ].copy()
    top_pets['adoption_probability'] = top_pets['adoption_probability'].apply(lambda x: f"{x:.4f}")
    top_pets['age_months'] = top_pets['age_months'].apply(lambda x: f"{x:.1f}")
    
    axes[1, 1].axis('off')
    table = axes[1, 1].table(cellText=top_pets.values,
                             colLabels=['ID', 'Prob', 'Age', 'Species', 'Sex'],
                             cellLoc='center',
                             loc='center')
    table.auto_set_font_size(False)
    table.set_fontsize(8)
    table.scale(1, 1.5)
    
    # Style header row
    for i in range(5):
        table[(0, i)].set_facecolor('#4CAF50')
        table[(0, i)].set_text_props(weight='bold', color='white')
    
    axes[1, 1].set_title(f'Top {N} Featured Pets (Lowest Adoption Probability)', 
                        pad=20, fontweight='bold')

    plt.tight_layout()
    filepath = os.path.join(CHARTS_DIR, "featured_pets_analysis.png")
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved: {filepath}")


def create_coefficient_plot(model, feature_names):
    """Create detailed coefficient plot for logistic regression model"""
    coef = model.named_steps['classifier'].coef_[0]
    coef_df = pd.DataFrame({'feature': feature_names, 'coef': coef})
    coef_df = coef_df.sort_values('coef')
    
    fig, ax = plt.subplots(figsize=(10, max(6, len(coef_df)*0.3)))
    date_str = datetime.now().strftime("%Y-%m-%d")
    
    colors = ['#27ae60' if x > 0 else '#e74c3c' for x in coef_df['coef']]
    bars = ax.barh(coef_df['feature'], coef_df['coef'], color=colors, edgecolor='black')
    ax.axvline(0, color='black', linewidth=1)
    ax.set_xlabel('Coefficient Value')
    ax.set_title(f'Feature Coefficients (Logistic Regression)\nDate: {date_str}', 
                fontweight='bold')
    ax.grid(True, alpha=0.3, axis='x')
    
    # Add value labels
    for i, v in enumerate(coef_df['coef']):
        ax.text(v + (0.01 if v > 0 else -0.01), i, f"{v:.3f}", 
               va='center', ha=('left' if v > 0 else 'right'), fontsize=8)
    
    plt.tight_layout()
    filepath = os.path.join(CHARTS_DIR, "coefficient_plot.png")
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved: {filepath}")


# =========================================================
# MAIN LOGIC
# =========================================================
print("\n1. CLEARING EXISTING FEATURED PETS...")
with db_connection.begin() as conn:
    conn.exec_driver_sql("DELETE FROM featured_pets")
print("SUCCESS: Cleared featured_pets table")

print("\n2. FETCHING AVAILABLE PETS...")
available_query = """
    SELECT p.*
    FROM pets p
    WHERE p.archived_at IS NULL
    AND p.id NOT IN (
        SELECT DISTINCT pet_id FROM adoption_applications
        WHERE status IN ('to be scheduled', 'adoption on-going', 'picked up')
        AND deleted_at IS NULL
    )
"""
available_pets = pd.read_sql(available_query, db_connection)
print(f"SUCCESS: Found {len(available_pets)} available pets")

print(f"\n3. FETCHING ADOPTION DATA ({TRAINING_WINDOW_MONTHS}-Month Window)...")
adopted_pets = fetch_adopted_pets(TRAINING_WINDOW_MONTHS)
print(f"Found {len(adopted_pets)} adopted pets (including soft-deleted applications).")

for df in [available_pets, adopted_pets]:
    df['age_months'] = df.apply(lambda x: convert_to_months(x['age'], x['age_unit']), axis=1)
    df['age_months'] = df['age_months'].clip(lower=0.25)

print("\n4. GENERATING DATA VISUALIZATIONS...")
create_adopted_pets_profile(adopted_pets)
create_distribution_comparison(available_pets, adopted_pets)

sex_count = len(pd.unique(pd.concat([available_pets['sex'], adopted_pets['sex']])))
species_count = len(pd.unique(pd.concat([available_pets['species'], adopted_pets['species']])))
actual_predictors_count = 1 + sex_count + species_count
actual_statistical_minimum = actual_predictors_count * SAMPLES_PER_PREDICTOR

if len(adopted_pets) < actual_statistical_minimum:
    print(f"\n5. USING FALLBACK STRATEGY...")
    print(f"   Only {len(adopted_pets)} adopted samples (need {actual_statistical_minimum} for ML)")
    
    # Feature exactly 25% of available pets (oldest ones)
    num_to_feature = int(len(available_pets) * FEATURE_PERCENTAGE)
    featured_pets_selection = available_pets.nlargest(num_to_feature, 'age_months').copy()
    
    featured_pets_data = pd.DataFrame({
        'pet_id': featured_pets_selection['id'],
        'adoption_probability': 0.1
    })
    strategy_used = "Fallback (Oldest Pets)"
    print(f"   Featured exactly {len(featured_pets_data)} pets ({FEATURE_PERCENTAGE*100}% of {len(available_pets)})")
else:
    print("\n5. USING MACHINE LEARNING STRATEGY...")
    adopted_pets['log_age_months'] = np.log1p(adopted_pets['age_months'])
    available_pets['log_age_months'] = np.log1p(available_pets['age_months'])
    adopted_pets['was_adopted'] = 1
    available_pets['was_adopted'] = 0
    full_data = pd.concat([adopted_pets, available_pets], ignore_index=True)

    features = ['log_age_months', 'sex', 'species']
    X = full_data[features]
    y = full_data['was_adopted']

    preprocessor = ColumnTransformer([
        ('num', RobustScaler(), ['log_age_months']),
        ('cat', OneHotEncoder(handle_unknown='ignore'), ['sex', 'species'])
    ])

    model = Pipeline([
        ('preprocessor', preprocessor),
        ('classifier', LogisticRegression(max_iter=1000, random_state=42))
    ])
    model.fit(X, y)
    
    print("\n6. GENERATING ML PERFORMANCE PLOTS...")
    create_ml_performance_plots(model, X, y)
    
    # Create coefficient plot
    numeric_feats = ['log_age_months']
    feature_names = get_feature_names_from_preprocessor(preprocessor, numeric_feats, ['sex', 'species'])
    create_coefficient_plot(model, feature_names)

    # Predict adoption probabilities for available pets
    available_pets['adoption_probability'] = model.predict_proba(available_pets[features])[:, 1]
    
    # Feature exactly 25% of available pets (lowest adoption probability)
    num_to_feature = int(len(available_pets) * FEATURE_PERCENTAGE)
    featured_pets_selection = available_pets.nsmallest(num_to_feature, 'adoption_probability')
    
    featured_pets_data = featured_pets_selection[['id', 'adoption_probability']].rename(columns={'id': 'pet_id'})
    strategy_used = "Machine Learning"
    print(f"   Featured exactly {len(featured_pets_data)} pets ({FEATURE_PERCENTAGE*100}% of {len(available_pets)})")

print(f"\n7. GENERATING FEATURED PETS ANALYSIS...")
create_featured_pets_analysis(featured_pets_data, available_pets, strategy_used)

print("\n8. SAVING FEATURED PETS TO DATABASE...")
# Add timestamps for Laravel compatibility
now = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
featured_pets_data['created_at'] = now
featured_pets_data['updated_at'] = now

# Don't include 'id' column - let the database auto-increment it
featured_pets_data.to_sql('featured_pets', db_connection, if_exists='append', index=False)
print(f"SUCCESS: Saved {len(featured_pets_data)} pets to featured_pets table")

print(f"\n{'='*60}")
print(f"SCRIPT COMPLETED SUCCESSFULLY at {datetime.now()}")
print(f"{'='*60}")
print(f"Charts saved in: {CHARTS_DIR}")
print(f"Strategy used: {strategy_used}")
print(f"Featured pets: {len(featured_pets_data)} ({(len(featured_pets_data)/len(available_pets)*100):.1f}% of available)")
print(f"{'='*60}")