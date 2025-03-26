📦 Museum Finder — Backend Overview
This backend powers the Museum Finder Web App by managing data access, import, and search functionality using PHP and MySQL.

🗃 How It Works
Database: MySQL (via XAMPP + phpMyAdmin)

Language: PHP

API Integration: OpenTripMap API (dynamic city-based museum imports)

Output Formats: JSON + XML

📂 Key Files
File Description
config.php Connects to local MySQL DB
get_museums.php Returns all museums as JSON
search_museums.php Returns filtered museums based on query
get_museums_xml.php Returns all museums in XML format
import_museums.php Imports museums based on city input using OpenTripMap
🌍 API Key Setup
Create a .env file in the backend root:

env
Copy
Edit
OPENTRIPMAP_API_KEY=your_key_here
The key is auto-loaded in import_museums.php. It is excluded from GitHub via .gitignore.

🤝 Frontend Integration
Frontend devs can call:

/get_museums.php to display all museums

/search_museums.php?query=art for live search

/get_museums_xml.php for XML requirement

/import_museums.php?city=Fargo, ND to import new locations

These endpoints return clean data, ready for AJAX fetch() calls.
