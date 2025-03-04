# Museum Finder Web Application

## Overview
The **Museum Finder Web Application** is a dynamic, database-backed web application that allows users to search for museums by name, location, and category. It provides an interactive map and detailed museum information, including addresses, contact details, and featured exhibits.

## Features
- 🔍 **Search Functionality**: Find museums by name, category, or location.
- 🗺 **Interactive Map**: Displays museums on a map using Google Maps API.
- 📋 **Museum Details**: Includes name, location, opening hours, contact info, and highlights.
- 🏛 **Database Integration**: Stores museum data in a MySQL database.
- 📱 **Responsive Design**: Works across different devices and browsers.

## Tech Stack
- **Frontend**: HTML, CSS, JavaScript
- **Backend**: Node.js (Express) / PHP
- **Database**: MySQL
- **API**: Google Maps API

## Repository Structure
```
museum-finder-webapp/
│── frontend/          # UI development (HTML, CSS, JavaScript)
│── backend/           # Server-side logic (Node.js/PHP, API endpoints)
│── database/          # Database schemas and queries (MySQL)
│── docs/              # Documentation, diagrams, and reports
│── README.md          # Project documentation
│── .gitignore         # Ignored files for version control
```

## Getting Started
### Clone the Repository
```sh
git clone https://github.com/YOUR_GITHUB_USERNAME/museum-finder-webapp.git
cd museum-finder-webapp
```

### Setup Instructions
#### If Using Node.js (Express)
```sh
cd backend
npm install
node server.js
```

#### If Using PHP
1. Install XAMPP (or any PHP server).
2. Move the `backend/` folder to `htdocs/`.
3. Start Apache & MySQL via XAMPP.
4. Access API at `http://localhost/museum-finder-webapp/backend/index.php`.

#### Database Setup (MySQL)
1. Create a database called `museum_finder`.
2. Import the schema from `database/schema.sql`.
3. Update `.env` or `config.php` with database credentials.

## Contribution Workflow
### Branching Strategy
- `main` → Protected branch, all changes must go through Pull Requests (PRs).
- `frontend` → UI development.
- `backend` → API & server-side logic.
- `database` → Database structure & queries.
- `feature-xyz` → New features or bug fixes.

### How to Contribute
1. Create a new branch:
   ```sh
   git checkout -b feature-your-task
   ```
2. Make changes and commit:
   ```sh
   git add .
   git commit -m "Description of changes"
   ```
3. Push your branch:
   ```sh
   git push origin feature-your-task
   ```
4. Open a **Pull Request** (PR) on GitHub.

## Repository Rules
✅ No direct pushes to `main` (must use PRs).  
✅ At least **2 approvals** are required before merging a PR.  
✅ Stale PR approvals are dismissed if new commits are added.  
✅ Force pushes and branch deletions are disabled.

## Next Steps
- [ ] Backend: Implement API endpoints for museum search and filtering.
- [ ] Frontend: Develop UI and integrate API.
- [ ] Database: Finalize schema and seed data.

---
🚀 Let's build an amazing project together! Reach out for any questions. Happy coding! 🎨🏛

