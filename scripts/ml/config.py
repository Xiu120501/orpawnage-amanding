import os

DB_CONFIG = {
    'username': os.getenv('DB_USERNAME', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
    'host': os.getenv('DB_HOST', 'localhost'),
    'database': os.getenv('DB_DATABASE', 'orpawnage'),
    'dialect': 'mysql',
    'driver': 'pymysql'
}