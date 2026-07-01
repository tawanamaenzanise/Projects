import pandas as pd
from sklearn.linear_model import LinearRegression
from database import get_db_connection

def get_forecast_data():
    conn = get_db_connection()

    query = "SELECT usage_date, quantity_used FROM consumption_history ORDER BY usage_date"
    df = pd.read_sql(query, conn)

    conn.close()

    # Convert dates to numbers
    df['usage_date'] = pd.to_datetime(df['usage_date'])
    df['days'] = (df['usage_date'] - df['usage_date'].min()).dt.days

    X = df[['days']]
    y = df['quantity_used']

    # Train model
    model = LinearRegression()
    model.fit(X, y)

    # Predict next 5 days
    future_days = [[i] for i in range(df['days'].max() + 1, df['days'].max() + 6)]
    predictions = model.predict(future_days)

    return {
        "actual": y.tolist(),
        "predicted": predictions.tolist()
    }