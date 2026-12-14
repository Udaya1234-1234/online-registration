# Online Application / Registration Form
Stack: HTML5, CSS3, JavaScript, jQuery, PHP.

## Run locally
    php -S localhost:8000
Open http://localhost:8000

## Run with Docker
    docker build -t registration-app .
    docker run -p 8080:10000 registration-app
Open http://localhost:8080

## Deploy on Render
1. Push this folder to a GitHub repository.
2. render.com -> New -> Web Service -> connect the repo.
3. Runtime: Docker. Instance type: Free. Click Create Web Service.
4. Use the generated https://<name>.onrender.com URL.

## View submissions
Open /admin.php (default password: admin123, or set the ADMIN_PASSWORD environment variable). Search, view all entries and download as CSV.
Data is stored in data/submissions.json. On Render's free tier this file resets on redeploy, so download the CSV before redeploying.
