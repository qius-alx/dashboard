import pandas as pd
import mysql.connector
import json
import sys
import os
import logging
from datetime import datetime

# Setup logging
script_dir = os.path.dirname(os.path.abspath(__file__))
log_file = os.path.join(script_dir, 'logs/python.log')
logging.basicConfig(filename=log_file, level=logging.ERROR,
                    format='%(asctime)s - %(levelname)s - %(message)s')

def analyze_data(file_path):
    try:
        # Check if file exists
        if not os.path.exists(file_path):
            error_msg = f"Error: File not found at {file_path}"
            logging.error(error_msg)
            return error_msg

        # Read Excel file
        df = pd.read_excel(file_path)

        # Connect to MySQL
        conn = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="hospital_db"
        )
        cursor = conn.cursor()

        # Clear existing data to avoid duplicates
        cursor.execute("TRUNCATE TABLE pacientes")
        conn.commit()

        # Insert new data into the database
        for index, row in df.iterrows():
            sql = "INSERT INTO pacientes (patient_id, age, gender, diagnosis, treatment_cost) VALUES (%s, %s, %s, %s, %s)"
            val = (str(row.get('patient_id')), int(row.get('age')), str(row.get('gender')), str(row.get('diagnosis')), float(row.get('treatment_cost')))
            cursor.execute(sql, val)
        conn.commit()

        # Perform data analysis
        analysis_results = {
            'last_analysis_timestamp': datetime.now().isoformat(),
            'patients_by_diagnosis': df['diagnosis'].value_counts().to_dict(),
            'average_treatment_cost': df['treatment_cost'].mean(),
            'gender_distribution': df['gender'].value_counts().to_dict()
        }

        # Save results to JSON file in the same directory as the script
        json_output_path = os.path.join(script_dir, 'resultados.json')
        with open(json_output_path, 'w') as f:
            json.dump(analysis_results, f, indent=4)

        return "Data analysis complete. Results saved."

    except Exception as e:
        error_msg = f"An error occurred: {str(e)}"
        logging.error(error_msg)
        return error_msg
    finally:
        if 'conn' in locals() and conn.is_connected():
            cursor.close()
            conn.close()

if __name__ == "__main__":
    if len(sys.argv) > 1:
        file_path = sys.argv[1]
        result = analyze_data(file_path)
        print(result)
    else:
        error_msg = "Error: No file path provided."
        logging.error(error_msg)
        print(error_msg)
