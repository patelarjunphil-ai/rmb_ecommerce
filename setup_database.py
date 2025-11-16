import sqlite3
import os

def main():
    db_file = os.path.join('writable', 'database.sqlite')
    schema_file = 'database_schema.sql'

    # Ensure the 'writable' directory exists
    os.makedirs('writable', exist_ok=True)

    # Connect to the database (this will create it if it doesn't exist)
    # and execute the script
    try:
        conn = sqlite3.connect(db_file)
        cursor = conn.cursor()

        with open(schema_file, 'r') as f:
            sql_script = f.read()

        cursor.executescript(sql_script)
        conn.commit()
        print("Database tables created successfully.")

    except sqlite3.Error as e:
        print(f"Database error: {e}")
    except FileNotFoundError:
        print(f"Error: {schema_file} not found.")
    finally:
        if 'conn' in locals() and conn:
            conn.close()

if __name__ == "__main__":
    main()
