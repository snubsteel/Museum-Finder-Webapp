document.addEventListener('DOMContentLoaded', (event) => {
    const searchBar = document.getElementById('search-bar');
    const categorySelect = document.getElementById('category');
    const locationInput = document.getElementById('location');
    const searchButton = document.getElementById('search-button');
    const resultsList = document.getElementById('results-list');
    
    const museums = [
      { name: "Smithsonian Museum", category: "history", location: "Washington, D.C." },
      { name: "Louvre Museum", category: "art", location: "Paris" },
      { name: "Metropolitan Museum of Art", category: "art", location: "New York" },
      { name: "British Museum", category: "history", location: "London" },
      // Add more museum entries here
    ];
  
    const performSearch = () => {
      const searchString = searchBar.value.toLowerCase();
      const selectedCategory = categorySelect.value.toLowerCase();
      const locationString = locationInput.value.toLowerCase();
      
      resultsList.innerHTML = ''; // Clear previous results
      
      museums.forEach(museum => {
        const matchesName = museum.name.toLowerCase().includes(searchString);
        const matchesCategory = selectedCategory ? museum.category.toLowerCase() === selectedCategory : true;
        const matchesLocation = museum.location.toLowerCase().includes(locationString);
  
        if (matchesName && matchesCategory && matchesLocation) {
          const listItem = document.createElement('li');
          const anchor = document.createElement('a');
          anchor.herf = museum.url;
          listItem.textContent = `${museum.name} - ${museum.location} (${museum.category})`;
          listItem.appendChild(anchor);
          resultsList.appendChild(listItem);
        }
      });
    };
  
    searchButton.addEventListener('click', performSearch);
    searchBar.addEventListener('input', performSearch);
    categorySelect.addEventListener('change', performSearch);
    locationInput.addEventListener('input', performSearch);
  });
  