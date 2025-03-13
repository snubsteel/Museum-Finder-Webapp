Museum Finder Web Application

Overview

The Museum Finder Web Application is a dynamic, database-backed web application that allows users to search for museums by name, location, and category. It provides an interactive map and detailed museum information, including addresses, contact details, and featured exhibits.

Features

🔍 Search Functionality: Find museums by name, category, or location.

🗺 Interactive Map: Displays museums on a map using Google Maps API or Leaflet.js.

📋 Museum Details: Includes name, location, opening hours, contact info, and highlights.

🏛 Database Integration: Stores museum data in a MySQL database.

📱 Responsive Design: Works across different devices and browsers.

⚡ AJAX & XML: Enhances interactivity for a seamless user experience.

Tech Stack

Frontend: HTML, CSS, JavaScript

Backend: PHP

Database: MySQL

API: Google Maps API or Leaflet.js

Interactivity: AJAX & XML

Repository Structure

museum-finder-webapp/
│── frontend/          # UI development (HTML, CSS, JavaScript)
│── backend/           # Server-side logic (PHP, API endpoints)
│── database/          # Database schemas, queries, and config files
│── assets/            # Images, videos, and other resources
│── docs/              # Documentation, diagrams, and reports
│── index.html         # Main entry point of the website
│── README.md          # Project documentation
│── .gitignore         # Ignored files for version control

Getting Started

Clone the Repository

git clone https://github.com/YOUR_GITHUB_USERNAME/museum-finder-webapp.git
cd museum-finder-webapp

Setup Instructions

Backend Setup (PHP & MySQL)

1. Install XAMPP (or any PHP server).
2. Move the `backend/` folder to `htdocs/`.
3. Start Apache & MySQL via XAMPP.
4. Import the schema from `database/schema.sql` into MySQL.
5. Update `backend/config.php` with your database credentials.
6. Access the API at `http://localhost/museum-finder-webapp/backend/index.php`.

Frontend Setup

Simply open index.html in a browser or serve it using a local development server.

Contribution Workflow

Branching Strategy

main → Protected branch, all changes must go through Pull Requests (PRs).

frontend → UI development.

backend → API & server-side logic.

database → Database structure & queries.

feature-xyz → New features or bug fixes.

How to Contribute

Create a new branch:

git checkout -b feature-your-task

Make changes and commit:

git add .
git commit -m "Description of changes"

Push your branch:

git push origin feature-your-task

Open a Pull Request (PR) on GitHub.

Repository Rules

✅ No direct pushes to main (must use PRs).✅ At least 1 approval is required before merging a PR.✅ Stale PR approvals are dismissed if new commits are added.✅ Force pushes and branch deletions are disabled.
