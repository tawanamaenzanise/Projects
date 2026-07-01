 Install requirements (Flask, MySQL connector, appropriate python interpreter)
 Import medistock_ai.sql into MySQL
 Run app.py

MediStock AI – Setup Instructions

1. Extract the project folder.

2. Open the project in a terminal (VS Code recommended).

3. Create a virtual environment:
   python -m venv .venv

4. Activate the virtual environment:
   Windows:
   .venv\Scripts\activate

5. Install required dependencies:
   pip install -r requirements.txt

6. Set up the database:

* Open MySQL Workbench
* Create a new database 
* Import the provided SQL file (healthcare_inventory.sql)

7. Run the application:
   python app.py

8. Open in browser:
   http://127.0.0.1:5000/



* Ensure MySQL server is running
* Update database credentials in database.py if needed
