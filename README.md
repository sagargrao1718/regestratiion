# Online Student Registration Form

A beginner-friendly **Online Student Registration Form** web application built using **HTML5**, **CSS3**, **JavaScript**, **jQuery**, and **PHP** (without any frameworks or databases).

## Project Folder Structure

```text
Online-Student-Registration/
│
├── index.php       # HTML5 form + PHP POST handling, validation, and receipt page
├── Dockerfile      # PHP 8.2 + Apache container configured for Render ($PORT)
├── render.yaml     # Render Blueprint for one-click Docker deployment
├── css/
│   └── style.css   # Responsive styling, validation states, and print styles
├── js/
│   └── script.js   # JavaScript & jQuery client-side validation and confirmation
└── README.md       # Project documentation and setup instructions
```

## Purpose of Every File

1. **`index.php`**: Contains the HTML5 registration form structure and the PHP server-side logic. When submitted via `POST`, PHP validates all fields, sanitizes user input using `htmlspecialchars()`, and displays a formatted **Student Application Receipt** with Print and Back buttons.
2. **`Dockerfile`**: Packages the app with `php:8.2-apache` and dynamically binds Apache to Render's `PORT` environment variable (falling back to `80` locally).
3. **`render.yaml`**: Render Blueprint configuration so Render automatically detects the Docker web service on the free tier.
4. **`css/style.css`**: Styles the centered form card, inputs, radio buttons, hoverable buttons, error highlights, responsive layouts (mobile, tablet, desktop), and `@media print` rules for clean printing.
5. **`js/script.js`**: Uses JavaScript and jQuery to validate required fields, email format, 10-digit mobile number, 6-digit PIN code, and date of birth in real time and on submit, preventing invalid submissions and showing a confirmation dialog.
6. **`README.md`**: Explains the project structure, local setup with XAMPP/Docker, Render deployment with GitHub, and common troubleshooting tips.

## How to Deploy on Render (with GitHub Connected)

1. **Sign in to Render**: Go to [dashboard.render.com](https://dashboard.render.com/) and sign in with your **GitHub** account.
2. **Create a New Web Service**:
   - Click **New +** -> **Web Service** (or **New +** -> **Blueprint** to use `render.yaml` automatically).
   - Connect and select your GitHub repository (`sagargrao1718/regestratiion`).
3. **Configure Service Settings** (if using **Web Service** manually):
   - **Name**: `online-student-registration` (or any name you prefer)
   - **Branch**: `main`
   - **Language / Runtime**: **Docker** (Render automatically detects `Dockerfile`)
   - **Instance Type**: **Free**
4. **Deploy**: Click **Create Web Service** (or **Apply** for Blueprint). Render will build the Docker image and start Apache on the assigned port.
5. **Open Live App**: Once the deploy status shows **Live**, click the generated `https://<your-service>.onrender.com` URL at the top of the dashboard. Every future `git push` to `main` will auto-deploy.

## How to Run Locally Using XAMPP

1. **Install XAMPP**: Download and install XAMPP from [apachefriends.org](https://www.apachefriends.org/).
2. **Copy Project Folder**: Copy the `Online-Student-Registration` folder into `C:\xampp\htdocs\`.
3. **Start Apache**: Open the **XAMPP Control Panel** and click **Start** next to **Apache** (MySQL is not needed).
4. **Open in Browser**: Visit `http://localhost/Online-Student-Registration/`.
5. **Test**: Fill out the form, test validation errors, submit valid data, and try the **Print Application** button.

## How to Host on InfinityFree (Free Cloud Hosting)

1. **Create Account**: Sign up for free at [infinityfree.com](https://www.infinityfree.com/).
2. **Create Hosting Account**: Click **Create Account**, choose a free subdomain (e.g., `mycollegeapp.epizy.com`), and finish setup.
3. **Open File Manager**: In the InfinityFree Client Area, click **File Manager** (or connect via FTP using FileZilla).
4. **Upload Files**:
   - Open the `htdocs` folder inside the File Manager.
   - Upload `index.php`, the `css` folder (`css/style.css`), and the `js` folder (`js/script.js`) directly into `htdocs`.
5. **Test Live Website**: Open your subdomain URL (e.g., `https://mycollegeapp.epizy.com`) in any browser and submit a test registration.

## Common Errors and Solutions

| Error | Cause | Solution |
| :--- | :--- | :--- |
| **PHP code shows as plain text** | Opened `index.php` directly via `file://` instead of a PHP server | Run through Apache in XAMPP (`http://localhost/Online-Student-Registration/`). |
| **404 Not Found in XAMPP** | Folder is not inside `C:\xampp\htdocs\` or URL has a typo | Check the exact folder name inside `htdocs` and match it in the URL. |
| **CSS or JS not loading** | Missing `css/` or `js/` folder, or wrong relative path | Ensure `css/style.css` and `js/script.js` are in the same folder structure as `index.php`. |
| **jQuery validation not working** | No internet connection (jQuery CDN failed to load) | Connect to the internet, or download `jquery-3.7.1.min.js` into `js/` and update the `<script>` tag. |
| **Apache won't start in XAMPP** | Port 80 is used by another app (like Skype or IIS) | Change Apache port to `8080` in XAMPP Config -> `httpd.conf` and visit `http://localhost:8080/Online-Student-Registration/`. |
