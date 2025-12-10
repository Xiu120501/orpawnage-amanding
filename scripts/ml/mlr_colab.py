"""
Pet Featuring Analysis - Notebook Version
Adapted for Jupyter/Colab notebooks
"""

import os
import sys
import warnings
from datetime import datetime, timedelta
import re

import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns

from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import RobustScaler, OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline

warnings.filterwarnings('ignore')

# ===================================
# CONFIGURATION - SET YOUR FILES HERE
# ===================================
ADOPTED_FILE = '/content/drive/MyDrive/Adopted.csv'      # Change this to your adopted pets file path
AVAILABLE_FILE = '/content/drive/MyDrive/Available.csv'  # Change this to your available pets file path
CUTOFF_DATE = '03/01/2025'        # Target prediction date (DD/MM/YYYY)

TRAINING_WINDOW_MONTHS = 6
SAMPLES_PER_PREDICTOR = 10
FEATURE_PERCENTAGE = 0.25  # Feature exactly 25% of available pets

plt.style.use('seaborn-v0_8')

# ---------------------------
# Helper functions
# ---------------------------

def parse_age_to_months(age_str):
    """Converts age string to total months."""
    if pd.isna(age_str) or str(age_str).strip() == '':
        return np.nan
    s = str(age_str).strip().lower().replace(',', '')
    
    match = re.search(r'([0-9]+(?:\.[0-9]+)?)\s*(week|month|year)s?', s)
    if match:
        value = float(match.group(1))
        unit = match.group(2)
        if unit.startswith('week'):
            return value / 4.0
        elif unit.startswith('month'):
            return value
        elif unit.startswith('year'):
            return value * 12.0
    return np.nan


def load_and_prepare_data(adopted_file, available_file, window_months=TRAINING_WINDOW_MONTHS, cutoff_target_date_str=None):
    """Loads and prepares the data."""
    if not os.path.exists(adopted_file):
        raise FileNotFoundError(f"Adopted file not found: {adopted_file}")
    if not os.path.exists(available_file):
        raise FileNotFoundError(f"Available file not found: {available_file}")

    adopted_pets = pd.read_csv(adopted_file)
    available_pets = pd.read_csv(available_file)

    # Normalize column names
    adopted_pets.columns = adopted_pets.columns.str.strip().str.upper()
    available_pets.columns = available_pets.columns.str.strip().str.upper()

    # Rename columns
    adopted_rename_map = {}
    if 'ID' in adopted_pets.columns:
        adopted_rename_map['ID'] = 'id'
    if 'DATE_ADOPTED' in adopted_pets.columns:
        adopted_rename_map['DATE_ADOPTED'] = 'adoption_date'
    if 'AGE' in adopted_pets.columns:
        adopted_rename_map['AGE'] = 'age_str'
    if 'SPECIES' in adopted_pets.columns:
        adopted_rename_map['SPECIES'] = 'species'
    if 'SEX' in adopted_pets.columns:
        adopted_rename_map['SEX'] = 'sex'

    adopted_pets = adopted_pets.rename(columns=adopted_rename_map)

    available_rename_map = {}
    if 'ID' in available_pets.columns:
        available_rename_map['ID'] = 'original_id'
    if 'AGE' in available_pets.columns:
        available_rename_map['AGE'] = 'age_str'
    if 'SPECIES' in available_pets.columns:
        available_rename_map['SPECIES'] = 'species'
    if 'SEX' in available_pets.columns:
        available_rename_map['SEX'] = 'sex'

    available_pets = available_pets.rename(columns=available_rename_map)

    # Standardize species and sex
    for df in [adopted_pets, available_pets]:
        df[['species', 'sex']] = df[['species', 'sex']].astype(str).apply(lambda col: col.str.strip())

    # Normalize species names
    mapping = {'CAT': 'Feline', 'DOG': 'Canine'}
    if 'species' in adopted_pets.columns:
        adopted_pets['species'] = adopted_pets['species'].replace(mapping)
    if 'species' in available_pets.columns:
        available_pets['species'] = available_pets['species'].replace(mapping)

    # Parse dates
    if 'adoption_date' in adopted_pets.columns and cutoff_target_date_str:
        adopted_pets['adoption_date'] = pd.to_datetime(adopted_pets['adoption_date'], format='%d/%m/%Y', errors='coerce')
        cutoff_target_date = datetime.strptime(cutoff_target_date_str, '%d/%m/%Y')
        cutoff_date = cutoff_target_date - timedelta(days=30 * window_months)
        adopted_pets = adopted_pets[adopted_pets['adoption_date'].notna() & (adopted_pets['adoption_date'] >= cutoff_date)].copy()

    # Parse ages
    if 'age_str' in adopted_pets.columns:
        adopted_pets['age_months'] = adopted_pets['age_str'].apply(parse_age_to_months)
    else:
        adopted_pets['age_months'] = np.nan

    if 'age_str' in available_pets.columns:
        available_pets['age_months'] = available_pets['age_str'].apply(parse_age_to_months)
    else:
        available_pets['age_months'] = np.nan

    # Flags
    adopted_pets['was_adopted'] = 1
    available_pets['was_adopted'] = 0

    # Preserve original IDs
    if 'original_id' not in available_pets.columns:
        available_pets['original_id'] = available_pets.index.astype(str)

    # Create internal unique IDs
    if 'id' in adopted_pets.columns:
        adopted_pets['id'] = pd.to_numeric(adopted_pets['id'], errors='coerce')
        max_adopted_id = adopted_pets['id'].dropna().max() if len(adopted_pets) > 0 else 0
        start_id = int(max_adopted_id) + 1 if not pd.isna(max_adopted_id) else 1
    else:
        start_id = 1

    available_pets = available_pets.reset_index(drop=True)
    available_pets['id'] = list(range(start_id, start_id + len(available_pets)))

    # Clip ages
    for df in [available_pets, adopted_pets]:
        if 'age_months' in df.columns:
            df['age_months'] = df['age_months'].clip(lower=0.25)

    return available_pets, adopted_pets


def create_improved_adopted_frequency_plots(adopted_pets, outpath="adopted_frequency_plots_improved.png"):
    if adopted_pets is None or len(adopted_pets) == 0:
        print("No adopted data available for plotting.")
        return

    fig, axes = plt.subplots(1, 3, figsize=(16, 5))
    fig.suptitle('Adopted Pets Profile (Last 6 Months)', fontsize=16, fontweight='bold', y=1.02)

    species_counts = adopted_pets['species'].value_counts()
    axes[0].barh(species_counts.index, species_counts.values, edgecolor='black')
    axes[0].set_xlabel('Number of Adoptions')
    axes[0].set_title('Species')

    sex_counts = adopted_pets['sex'].value_counts()
    axes[1].bar(sex_counts.index, sex_counts.values, edgecolor='black')
    axes[1].set_ylabel('Number of Adoptions')
    axes[1].set_title('Sex')

    age_data = adopted_pets['age_months'].dropna()
    axes[2].hist(age_data, bins=20, edgecolor='black')
    if len(age_data) > 0:
        axes[2].axvline(age_data.median(), color='red', linestyle='--', label=f'Median: {age_data.median():.1f} mo')
        axes[2].legend()
    axes[2].set_title('Age Distribution (Months)')

    plt.tight_layout()
    plt.savefig(outpath, dpi=300, bbox_inches='tight')
    plt.show()  # Display in notebook
    print(f"Saved: {outpath}")


def create_improved_distribution_comparison(available_pets, adopted_pets, outpath="distribution_comparison_improved.png"):
    fig, axes = plt.subplots(2, 2, figsize=(14, 10))
    fig.suptitle('Available vs Adopted Pets Comparison', fontsize=16, fontweight='bold', y=0.995)

    axes[0, 0].boxplot([adopted_pets['age_months'].dropna(), available_pets['age_months'].dropna()], 
                       labels=['Adopted', 'Available'], patch_artist=True)
    axes[0, 0].set_title('Age Distribution Comparison')

    df_combined = pd.concat([
        adopted_pets[['species']].assign(Status='Adopted'),
        available_pets[['species']].assign(Status='Available')
    ], ignore_index=True)
    species_data = df_combined.groupby(['species', 'Status']).size().unstack(fill_value=0)
    species_data.plot(kind='bar', ax=axes[0, 1])
    axes[0, 1].set_title('Species Distribution')

    df_combined2 = pd.concat([
        adopted_pets[['sex']].assign(Status='Adopted'),
        available_pets[['sex']].assign(Status='Available')
    ], ignore_index=True)
    sex_data = df_combined2.groupby(['sex', 'Status']).size().unstack(fill_value=0)
    sex_data.plot(kind='bar', ax=axes[1, 0])
    axes[1, 0].set_title('Sex Distribution')

    axes[1, 1].axis('off')
    summary_data = [
        ['Metric', 'Adopted', 'Available'],
        ['Total Count', len(adopted_pets), len(available_pets)],
        ['Median Age', f"{adopted_pets['age_months'].median():.1f}", f"{available_pets['age_months'].median():.1f}"],
    ]
    table = axes[1, 1].table(cellText=summary_data, loc='center')
    table.scale(1, 2)

    plt.tight_layout()
    plt.savefig(outpath, dpi=300, bbox_inches='tight')
    plt.show()  # Display in notebook
    print(f"Saved: {outpath}")


def create_improved_featured_pets_plot(featured_pets_data, available_pets, N=15, outpath="featured_pets_improved.png"):
    if featured_pets_data is None or len(featured_pets_data) == 0:
        print("No featured pets to visualize.")
        return

    featured = featured_pets_data.merge(available_pets[['id', 'species', 'sex', 'age_months', 'original_id']], 
                                       left_on='pet_id', right_on='id', how='left')
    top_n = featured.nsmallest(N, 'adoption_probability').copy()
    top_n['label'] = 'ID ' + top_n['original_id'].astype(str) + ' | ' + top_n['species'].astype(str) + ' | ' + top_n['sex'].astype(str)

    fig, ax = plt.subplots(figsize=(10, max(6, len(top_n)*0.4)))
    y = np.arange(len(top_n))
    ax.barh(y, top_n['adoption_probability'], edgecolor='black')
    ax.set_yticks(y)
    ax.set_yticklabels(top_n['label'])
    ax.set_xlabel('Predicted Adoption Probability')
    ax.set_title('Featured Pets (Lowest Adoption Probability)')

    for i, v in enumerate(top_n['adoption_probability']):
        ax.text(v + 0.005, i, f"{v:.3f}", va='center')

    plt.tight_layout()
    plt.savefig(outpath, dpi=300, bbox_inches='tight')
    plt.show()  # Display in notebook
    print(f"Saved: {outpath}")


def get_feature_names_from_preprocessor(preprocessor, numeric_features, categorical_features):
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


def create_improved_coefficient_plot(model, feature_names, outpath="coefficient_plot_improved.png"):
    coef = model.named_steps['classifier'].coef_[0]
    coef_df = pd.DataFrame({'feature': feature_names, 'coef': coef})
    coef_df = coef_df.sort_values('coef')

    fig, ax = plt.subplots(figsize=(10, max(6, len(coef_df)*0.25)))
    colors = ['#27ae60' if x > 0 else '#e74c3c' for x in coef_df['coef']]
    ax.barh(coef_df['feature'], coef_df['coef'], color=colors, edgecolor='black')
    ax.axvline(0, color='black')
    ax.set_title('Feature Coefficients (Logistic Regression)')
    ax.set_xlabel('Coefficient')

    for i, v in enumerate(coef_df['coef']):
        ax.text(v + (0.01 if v > 0 else -0.01), i, f"{v:.3f}", va='center', ha=('left' if v>0 else 'right'))

    plt.tight_layout()
    plt.savefig(outpath, dpi=300, bbox_inches='tight')
    plt.show()  # Display in notebook
    print(f"Saved: {outpath}")


# ---------------------------
# Main execution
# ---------------------------

def run_analysis(adopted_file, available_file, cutoff_date):
    """Main analysis function"""
    # Load and clean
    available_pets, adopted_pets = load_and_prepare_data(adopted_file, available_file, 
                                                         window_months=TRAINING_WINDOW_MONTHS, 
                                                         cutoff_target_date_str=cutoff_date)

    print(f"Loaded {len(adopted_pets)} adopted pets and {len(available_pets)} available pets")

    # Save summary plots
    create_improved_adopted_frequency_plots(adopted_pets)

    # Determine minimum sample requirement
    sex_count = len(pd.unique(pd.concat([available_pets['sex'], adopted_pets['sex']])))
    species_count = len(pd.unique(pd.concat([available_pets['species'], adopted_pets['species']])))
    actual_predictors_count = 1 + sex_count + species_count
    actual_statistical_minimum = actual_predictors_count * SAMPLES_PER_PREDICTOR

    featured_pets_data = pd.DataFrame()
    strategy_used = None

    if len(adopted_pets) < actual_statistical_minimum:
        # Fallback heuristic - feature exactly 25% of oldest pets
        num_to_feature = int(len(available_pets) * FEATURE_PERCENTAGE)
        featured_pets_selection = available_pets.nlargest(num_to_feature, 'age_months').copy()
        
        featured_pets_data = pd.DataFrame({'pet_id': featured_pets_selection['id'], 'adoption_probability': 0.1})
        strategy_used = 'Fallback (Oldest Pets)'
        print(f"\n⚠️ Using fallback strategy: only {len(adopted_pets)} adopted samples (need {actual_statistical_minimum} for ML)")
        print(f"   Featured exactly {len(featured_pets_data)} pets ({FEATURE_PERCENTAGE*100}% of {len(available_pets)})")
    else:
        # ML strategy
        adopted_pets['log_age_months'] = np.log1p(adopted_pets['age_months'])
        available_pets['log_age_months'] = np.log1p(available_pets['age_months'])
        full_data = pd.concat([adopted_pets, available_pets], ignore_index=True)

        features = ['log_age_months', 'sex', 'species']
        X = full_data[features]
        y = full_data['was_adopted']

        try:
            ohe = OneHotEncoder(handle_unknown='ignore', sparse_output=False)
        except TypeError:
            ohe = OneHotEncoder(handle_unknown='ignore', sparse=False)

        preprocessor = ColumnTransformer([
            ('num', RobustScaler(), ['log_age_months']),
            ('cat', ohe, ['sex', 'species'])
        ])

        model = Pipeline([
            ('preprocessor', preprocessor),
            ('classifier', LogisticRegression(max_iter=1000, random_state=42))
        ])

        model.fit(X, y)

        available_features_df = available_pets[['log_age_months', 'sex', 'species']].copy()
        available_pets['adoption_probability'] = model.predict_proba(available_features_df)[:, 1]

        # Feature exactly 25% of pets with lowest adoption probability
        num_to_feature = int(len(available_pets) * FEATURE_PERCENTAGE)
        featured_pets_selection = available_pets.nsmallest(num_to_feature, 'adoption_probability').copy()
        
        featured_pets_data = featured_pets_selection[['id', 'adoption_probability']].rename(columns={'id': 'pet_id'})
        strategy_used = 'Machine Learning'
        print(f"\n✅ Trained ML model successfully!")
        print(f"   Featured exactly {len(featured_pets_data)} pets ({FEATURE_PERCENTAGE*100}% of {len(available_pets)})")

        # Create coefficient plot
        numeric_feats = ['log_age_months']
        try:
            feature_names = get_feature_names_from_preprocessor(preprocessor, numeric_feats, ['sex', 'species'])
        except Exception:
            sex_cats = sorted(pd.concat([available_pets['sex'], adopted_pets['sex']]).unique())
            species_cats = sorted(pd.concat([available_pets['species'], adopted_pets['species']]).unique())
            ohe_names = [f"sex_{s}" for s in sex_cats] + [f"species_{s}" for s in species_cats]
            feature_names = numeric_feats + ohe_names

        create_improved_coefficient_plot(model, feature_names)

    # Visualize featured pets
    create_improved_featured_pets_plot(featured_pets_data, available_pets)

    # Final output table
    if len(featured_pets_data) > 0:
        featured_pets_output = featured_pets_data.merge(available_pets[['id', 'original_id']], 
                                                        left_on='pet_id', right_on='id', how='left')
        featured_pets_output = featured_pets_output[['original_id', 'adoption_probability']].sort_values('adoption_probability', ascending=True).rename(columns={'original_id': 'pet_id'})
        featured_pets_output['adoption_probability'] = featured_pets_output['adoption_probability'].apply(lambda x: f"{x:.4f}")
        print('\n' + '='*60)
        print('FEATURED PETS (from Available.csv):')
        print('='*60)
        print(featured_pets_output.to_string(index=False))
        print('='*60)
        print(f"\n📊 Featured {len(featured_pets_data)} pets ({(len(featured_pets_data)/len(available_pets)*100):.1f}% of available)")
    else:
        print('\n⚠️ No featured pets identified.')

    print(f"📊 Strategy used: {strategy_used}")
    print(f"✅ Analysis complete! Check the generated PNG files for visualizations.")

# ---------------------------
# RUN THE ANALYSIS
# ---------------------------

try:
    run_analysis(ADOPTED_FILE, AVAILABLE_FILE, CUTOFF_DATE)
except Exception as e:
    print(f"❌ Error: {e}")
    import traceback
    traceback.print_exc()