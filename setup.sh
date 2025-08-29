cd database
sqlite3 mydb.db < database.sql
cd ..
cd docs/pfp
find . -maxdepth 1 -type f ! -name 'placeholder' -exec rm {} +
cd ../..
cd docs/service
find . -maxdepth 1 -type f ! -name 'placeholder' -exec rm {} +
cd ../..