# Museum Finder Web Application

A full-stack web application that helps users discover museums around the world by searching through name, location, or category filters.

![Museum Finder Screenshot](frontend/Museum-of-Fine-Arts.jpg)

## 🌟 Features

- **Smart Search**: Find museums by name, location, or category
- **Live API Integration**: Automatically searches external API when database results are empty
- **Data Persistence**: Stores API results in database for future use
- **Responsive Design**: Works on desktop and mobile devices
- **Interactive Results**: Expandable museum details with website and map links
- **Multiple Output Formats**: JSON and XML data endpoints

## 🔧 Tech Stack

### Frontend

- HTML5
- CSS3
- Vanilla JavaScript (ES6+)

### Backend

- PHP 7.4+
- MySQL Database
- RESTful API architecture

### External APIs

- OpenTripMap API for museum data

## 📁 Project Structure

```
museum_finder/
├── backend/                 # Server-side code
│   ├── api_helper.php       # Helper functions for API interactions
│   ├── config.php           # Database configuration
│   ├── get_museums.php      # Main endpoint for museum searches
│   ├── get_museums_xml.php  # XML output endpoint
│   ├── get_live_museums.php # Direct API access endpoint
│   ├── import_museums.php   # Utility to import museums by city
│   ├── search_museums.php   # Simple search endpoint
│   └── .env                 # API keys (not in repository)
│
├── database/                # Database scripts
│   └── schema.sql           # Database schema definition
│
├── frontend/                # Client-side code
│   ├── index.html           # Main entry point
│   ├── search.js            # Search functionality
│   ├── styles.css           # Styling
│   └── Museum-of-Fine-Arts.jpg # Background image
│
├── README.md                # Project documentation
└── .gitignore               # Git ignore configuration
```

## 🔍 How It Works

1. **User enters search criteria** in the frontend interface
2. **Frontend sends a request** to `get_museums.php` with search parameters
3. **Backend searches the database** for matching museums
4. If no results are found and a location is provided, the system **automatically queries the OpenTripMap API**
5. **API results are formatted** and returned to the frontend
6. New API results are **saved to the database** for future searches
7. Frontend **displays the results** with interactive elements

## 🚀 Setup Instructions

### Prerequisites

- Web server with PHP 7.4+ (e.g., Apache, Nginx)
- MySQL database
- API key for OpenTripMap

### Database Setup

1. Create a MySQL database
2. Import the schema from `database/schema.sql`:
   ```
   mysql -u username -p database_name < database/schema.sql
   ```

### API Configuration

1. Create a `.env` file in the `backend/` directory:
   ```
   OPENTRIPMAP_API_KEY=your_api_key_here
   ```

### Backend Configuration

1. Update `backend/config.php` with your database credentials:
   ```php
   $dbHost     = "your_db_host";
   $dbUsername = "your_db_username";
   $dbPassword = "your_db_password";
   $dbName     = "your_db_name";
   ```

## 🌐 Deployment Instructions

### Local Development

1. Clone the repository to your local XAMPP/WAMP/MAMP htdocs directory
2. Configure the database and API key as described above
3. Access the application at `http://localhost/museum_finder/frontend/index.html`

### Hosting on InfinityFree

1. Create an account on InfinityFree
2. Upload all project folders to the `/htdocs/` directory
3. Configure the database using the tools provided by InfinityFree
4. Update `backend/config.php` with your InfinityFree database credentials
5. Access the application at `http://yourdomain.infinityfreeapp.com/frontend/index.html`

## 🔄 API Endpoints

| Endpoint                        | Description                       | Parameters                      |
| ------------------------------- | --------------------------------- | ------------------------------- |
| `/backend/get_museums.php`      | Main endpoint for museum searches | `location`, `category`, `query` |
| `/backend/get_museums_xml.php`  | Returns all museums in XML format | None                            |
| `/backend/search_museums.php`   | Simple text search                | `query`                         |
| `/backend/import_museums.php`   | Import museums for a city         | `city`                          |
| `/backend/get_live_museums.php` | Direct API access                 | `location`, `radius`, `limit`   |

## 👥 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b new-feature`
3. Commit your changes: `git commit -am 'Add some feature'`
4. Push to the branch: `git push origin new-feature`
5. Submit a pull request
