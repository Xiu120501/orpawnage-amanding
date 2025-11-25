import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns
from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import RobustScaler, OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from datetime import datetime, timedelta
import warnings
import re

# Suppress harmless warnings
warnings.filterwarnings('ignore')

# =========================================================
# CONFIGURATION AND CONSTANTS
# =========================================================
TRAINING_WINDOW_MONTHS = 6
SAMPLES_PER_PREDICTOR = 10
ESTIMATED_PREDICTORS_COUNT = 6

print("=== COMPLETE FEATURED PETS ML SCRIPT (CORRECTED) ===")

# Plot style setup
plt.style.use('seaborn-v0_8')

# =========================================================
# HELPER FUNCTIONS (Data Loading and Cleaning)
# =========================================================
def parse_age_to_months(age_str):
    """Converts age string (e.g., '3 months', '1 year', '2 weeks') to total months."""
    if pd.isna(age_str) or age_str == '':
        return np.nan
    age_str = str(age_str).strip().lower().replace(',', '')
    
    match = re.search(r'(\d+)\s*(week|month|year)s?', age_str)
    
    if match:
        value = int(match.group(1))
        unit = match.group(2)
        
        if unit.startswith('week'):
            # Approximation: 4 weeks per month
            return value / 4.0
        elif unit.startswith('month'):
            return float(value)
        elif unit.startswith('year'):
            return value * 12.0
            
    return np.nan

def load_and_prepare_data(adopted_file, available_file, window_months=6, cutoff_target_date_str='03/01/2025'):
    """Loads CSV data, cleans it, applies the adoption date filter, and prepares features."""
    
    # --- Adopted Pets Data ---
    adopted_pets = pd.read_csv(adopted_file)

    adopted_pets.rename(columns={
        'ID': 'id',
        # *** FIX: The column name is 'date_adopted' in the file. We rename it to 'adoption_date'.
        'date_adopted': 'adoption_date', 
        'age': 'age_str',
        'species': 'species',
        'sex': 'sex'
    }, inplace=True)
    
    for col in ['species', 'sex']:
        adopted_pets[col] = adopted_pets[col].astype(str).str.strip()
    
    # --- Species Normalization: 'CAT' -> 'Feline', 'DOG' -> 'Canine' ---
    adopted_pets['species'] = adopted_pets['species'].replace({'CAT': 'Feline', 'DOG': 'Canine'})

    # Convert adoption_date and apply filter (Date format: DD/MM/YYYY)
    # *** FIX APPLIED HERE: Use the renamed column 'adoption_date' to parse the dates.
    adopted_pets['adoption_date'] = pd.to_datetime(adopted_pets['adoption_date'], format='%d/%m/%Y', errors='coerce') 
    
    # Calculate 6-month cutoff date backwards from the target prediction date
    cutoff_target_date = datetime.strptime(cutoff_target_date_str, '%d/%m/%Y')
    cutoff_date = cutoff_target_date - timedelta(days=30 * window_months)
    adopted_pets = adopted_pets[adopted_pets['adoption_date'] >= cutoff_date].copy()
    
    adopted_pets['age_months'] = adopted_pets['age_str'].apply(parse_age_to_months)
    adopted_pets['was_adopted'] = 1
    
    # --- Available Pets Data ---
    available_pets = pd.read_csv(available_file)

    available_pets.rename(columns={
        'SPECIES': 'species',
        'AGE': 'age_str',
        'SEX': 'sex'
    }, inplace=True)
    
    for col in ['species', 'sex']:
        available_pets[col] = available_pets[col].astype(str).str.strip()

    # --- Species Normalization ---
    available_pets['species'] = available_pets['species'].replace({'CAT': 'Feline', 'DOG': 'Canine'})
    
    # Generate unique IDs for available pets
    if len(adopted_pets) > 0 and 'id' in adopted_pets.columns:
        adopted_pets['id'] = pd.to_numeric(adopted_pets['id'], errors='coerce')
        max_adopted_id = adopted_pets['id'].dropna().max()
        start_id = int(max_adopted_id) + 1 if pd.notna(max_adopted_id) else 1
    else:
        start_id = 1
        
    available_pets['id'] = range(start_id, start_id + len(available_pets))

    available_pets['age_months'] = available_pets['age_str'].apply(parse_age_to_months)
    available_pets['was_adopted'] = 0
    
    # Apply final cleaning and clipping for both
    for df in [available_pets, adopted_pets]:
        if 'age_months' in df.columns:
            # Clip age at a quarter month (approx 1 week)
            df['age_months'] = df['age_months'].clip(lower=0.25) 

    return available_pets, adopted_pets

# =========================================================
# CUSTOM PLOTTING FUNCTIONS
# =========================================================
def create_adopted_frequency_plots(adopted_pets):
    """Generates frequency plots for adopted pets: species, sex, and age."""
    
    sns.set_palette("Set2")
    
    fig, axes = plt.subplots(1, 3, figsize=(18, 6))
    fig.suptitle('Frequency Distribution of Adopted Pets (Last 6 Months)', fontsize=16, fontweight='bold')

    # 1. Species Frequency (Bar Chart)
    species_order = adopted_pets['species'].value_counts().index
    sns.countplot(y='species', data=adopted_pets, order=species_order, ax=axes[0], palette='Set2')
    axes[0].set_title('Adopted Species Frequency')
    axes[0].set_xlabel('Count')
    axes[0].set_ylabel('Species')
    axes[0].grid(axis='x', alpha=0.3)
    
    # 2. Sex Frequency (Bar Chart)
    sex_order = adopted_pets['sex'].value_counts().index
    sns.countplot(x='sex', data=adopted_pets, order=sex_order, ax=axes[1], palette='Set2')
    axes[1].set_title('Adopted Sex Frequency')
    axes[1].set_xlabel('Sex')
    axes[1].set_ylabel('Count')
    axes[1].grid(axis='y', alpha=0.3)
    
    # 3. Age Frequency (Histogram/KDE)
    sns.histplot(adopted_pets['age_months'], bins=15, kde=True, ax=axes[2], color='darkgreen')
    axes[2].set_title('Adopted Age Frequency')
    axes[2].set_xlabel('Age in Months')
    axes[2].set_ylabel('Frequency')
    axes[2].grid(axis='y', alpha=0.3)

    plt.tight_layout(rect=[0, 0.03, 1, 0.95])
    filepath = "adopted_frequency_plots.png"
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved adopted frequency plots: {filepath}")

def create_custom_distribution_plots(available_pets, adopted_pets):
    """Generates custom plots for Age, Species, and Sex distributions (Adopted vs. Available)."""
    
    sns.set_palette("viridis")
    
    fig, axes = plt.subplots(1, 3, figsize=(18, 6))
    fig.suptitle('Pet Distribution Analysis: Available vs. Adopted Pets', fontsize=16, fontweight='bold')

    # 1. Age Distribution (KDE Plot)
    sns.kdeplot(adopted_pets['age_months'], ax=axes[0], label='Adopted', fill=True, alpha=0.6, color='skyblue')
    sns.kdeplot(available_pets['age_months'], ax=axes[0], label='Available', fill=True, alpha=0.6, color='salmon')
    axes[0].set_title('Age Distribution (Kernel Density Estimate)')
    axes[0].set_xlabel('Age in Months (log scale)')
    axes[0].set_xscale('log')
    axes[0].legend()
    axes[0].grid(True, alpha=0.3)

    # Prepare combined data for count plots
    df_adopted = adopted_pets[['species', 'sex']].assign(status='Adopted')
    df_available = available_pets[['species', 'sex']].assign(status='Available')
    df_combined = pd.concat([df_adopted, df_available], ignore_index=True)

    # 2. Species Distribution (Grouped Bar Chart)
    species_counts = df_combined.groupby(['species', 'status']).size().unstack(fill_value=0)
    species_counts.plot(kind='bar', ax=axes[1], color=['skyblue', 'salmon'], rot=0)
    axes[1].set_title('Species Count Distribution')
    axes[1].set_xlabel('Species')
    axes[1].set_ylabel('Count')
    axes[1].grid(axis='y', alpha=0.3)
    
    # 3. Sex Distribution (Grouped Bar Chart)
    sex_counts = df_combined.groupby(['sex', 'status']).size().unstack(fill_value=0)
    sex_counts.plot(kind='bar', ax=axes[2], color=['skyblue', 'salmon'], rot=0)
    axes[2].set_title('Sex Count Distribution')
    axes[2].set_xlabel('Sex')
    axes[2].set_ylabel('Count')
    axes[2].grid(axis='y', alpha=0.3)

    plt.tight_layout(rect=[0, 0.03, 1, 0.95])
    filepath = "custom_distributions.png"
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved custom distribution plots: {filepath}")

def create_custom_featured_analysis(featured_pets_data, available_pets, N=10):
    """Generates a custom plot for featured pets by their low probability."""
    
    if len(featured_pets_data) == 0:
        print("No pets were selected to be featured for probability visualization.")
        return

    featured_with_details = featured_pets_data.merge(
        available_pets[['id', 'age_months', 'species', 'sex']],
        left_on='pet_id', right_on='id', how='left'
    )

    # Sort by lowest probability to highlight those most in need of featuring
    top_n_featured = featured_with_details.sort_values('adoption_probability', ascending=True).head(N).copy()
    
    # Create descriptive Pet ID label (e.g., 127 (F9m))
    top_n_featured['Pet ID'] = (top_n_featured['pet_id'].astype(str) + 
                                ' (' + top_n_featured['species'].str.slice(0, 1) + 
                                top_n_featured['age_months'].round().astype(int).astype(str) + 'm)')
    
    fig, ax = plt.subplots(figsize=(10, 8))
    
    # Horizontal Bar Chart for Top N Featured Pets' Probability
    sns.barplot(x='adoption_probability', y='Pet ID', data=top_n_featured, ax=ax, palette='plasma')
    ax.set_title(f'Top {min(N, len(featured_pets_data))} Featured Pets by Lowest Adoption Probability', fontsize=14, fontweight='bold')
    ax.set_xlabel('Predicted Adoption Probability (Lower is better for featuring)')
    ax.set_ylabel('Pet ID (Species/Age)')
    ax.grid(axis='x', alpha=0.3)
    
    # Add probability values on the bars
    for p in ax.patches:
        width = p.get_width()
        ax.text(width * 1.01, p.get_y() + p.get_height() / 2,
                f'{width:.4f}', ha = 'left', va = 'center')

    plt.tight_layout()
    filepath = "custom_featured_analysis.png"
    plt.savefig(filepath, dpi=300, bbox_inches='tight')
    plt.close(fig)
    print(f"Saved custom featured analysis plots: {filepath}")


# =========================================================
# MAIN EXECUTION
# =========================================================
AVAILABLE_FILE = '/content/drive/MyDrive/Available.csv'
ADOPTED_FILE = '/content/drive/MyDrive/Adopted.csv'

print(f"\n1. LOADING AND PREPARING DATA ({TRAINING_WINDOW_MONTHS}-Month Window)...")
available_pets, adopted_pets = load_and_prepare_data(ADOPTED_FILE, AVAILABLE_FILE)
print(f"Adopted Pets for training: {len(adopted_pets)}, Available Pets for prediction: {len(available_pets)}")

print("\n2. GENERATING ADOPTED FREQUENCY PLOTS...")
create_adopted_frequency_plots(adopted_pets)

print("\n3. GENERATING COMPARISON DISTRIBUTION PLOTS...")
create_custom_distribution_plots(available_pets, adopted_pets)


# Calculate dynamic statistical minimum
sex_count = len(pd.unique(pd.concat([available_pets['sex'], adopted_pets['sex']])))
species_count = len(pd.unique(pd.concat([available_pets['species'], adopted_pets['species']])))
actual_predictors_count = 1 + sex_count + species_count
actual_statistical_minimum = actual_predictors_count * SAMPLES_PER_PREDICTOR

if len(adopted_pets) < actual_statistical_minimum:
    print(f"\n4. TRAINING DATA SAMPLE TOO SMALL ({len(adopted_pets)} < {actual_statistical_minimum})...")
    print("USING FALLBACK STRATEGY (Oldest Pets)...")
    
    # Fallback Strategy: Select the oldest 25% of pets
    age_threshold = available_pets['age_months'].quantile(0.75)
    featured_pets_selection = available_pets[available_pets['age_months'] >= age_threshold].copy()
    featured_pets_data = pd.DataFrame({
        'pet_id': featured_pets_selection['id'],
        'adoption_probability': 0.1 # Placeholder low probability
    })
    strategy_used = "Fallback (Oldest Pets)"
else:
    print(f"\n4. TRAINING DATA SAMPLE IS ADEQUATE ({len(adopted_pets)} >= {actual_statistical_minimum})...")
    print("USING MACHINE LEARNING STRATEGY (Multivariate Logistic Regression)...")
    
    # Feature Engineering
    adopted_pets['log_age_months'] = np.log1p(adopted_pets['age_months'])
    available_pets['log_age_months'] = np.log1p(available_pets['age_months'])

    full_data = pd.concat([adopted_pets, available_pets], ignore_index=True)

    features = ['log_age_months', 'sex', 'species']
    X = full_data[features]
    y = full_data['was_adopted']

    # Define Preprocessor and Model Pipeline
    preprocessor = ColumnTransformer([
        ('num', RobustScaler(), ['log_age_months']),
        ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), ['sex', 'species'])
    ])

    model = Pipeline([
        ('preprocessor', preprocessor),
        ('classifier', LogisticRegression(max_iter=1000, random_state=42))
    ])
    model.fit(X, y)

    # Prediction and Selection (bottom 25% probability)
    available_pets['adoption_probability'] = model.predict_proba(available_pets[features])[:, 1]
    prob_threshold = available_pets['adoption_probability'].quantile(0.25)
    featured_pets_selection = available_pets[available_pets['adoption_probability'] <= prob_threshold]
    featured_pets_data = featured_pets_selection[['id', 'adoption_probability']].rename(columns={'id': 'pet_id'})
    strategy_used = "Machine Learning"

print(f"\n5. FEATURED PETS ANALYSIS ({strategy_used})...")
create_custom_featured_analysis(featured_pets_data, available_pets)

print("\n6. FEATURED PETS OUTPUT:")
featured_pets_output = featured_pets_data.sort_values('adoption_probability', ascending=True)
featured_pets_output['adoption_probability'] = featured_pets_output['adoption_probability'].apply(lambda x: f"{x:.4f}")
print("--- Recommended pets for featuring (lowest probability first) ---")
print(featured_pets_output.to_markdown(index=False))

print(f"\nSCRIPT COMPLETED SUCCESSFULLY at {datetime.now()}")
print("All charts saved.")