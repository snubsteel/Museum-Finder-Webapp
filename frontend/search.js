document.addEventListener('DOMContentLoaded', () => {
    // DOM elements
    const searchBar = document.getElementById('search-bar');
    const categorySelect = document.getElementById('category');
    const locationInput = document.getElementById('location');
    const searchButton = document.getElementById('search-button');
    const resultsList = document.getElementById('results-list');
    
    // State variables
    let isSearching = false;
    let lastSearchParams = { query: '', category: '', location: '' };
    
    // Remove the old search mode toggle - we now use auto-fallback
    const searchModeToggleOld = document.getElementById('search-mode-toggle');
    if (searchModeToggleOld) {
        const container = searchModeToggleOld.closest('.search-mode-container');
        if (container) {
            container.remove();
        }
    }

    // Helper functions
    const debounce = (func, delay) => {
        let timeoutId;
        return function() {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(this, arguments), delay);
        };
    };

    const showLoading = () => {
        resultsList.innerHTML = '<li class="loading">Searching for museums...</li>';
    };

    const showError = (message) => {
        resultsList.innerHTML = `<li class="error">${message}</li>`;
    };

    const showNoResults = (message) => {
        resultsList.innerHTML = `<li class="no-results">${message}</li>`;
    };

    // Create a museum list item with all available information
    const createMuseumListItem = (museum) => {
        const listItem = document.createElement('li');
        
        // Add source indicator class
        if (museum.source === 'api') {
            listItem.classList.add('live-result');
        }
        
        // Museum name (always show)
        const museumName = document.createElement('div');
        museumName.className = 'museum-name';
        museumName.textContent = museum.name;
        
        // Add source badge for API results
        if (museum.source === 'api') {
            const sourceBadge = document.createElement('span');
            sourceBadge.className = 'source-badge';
            sourceBadge.textContent = 'NEW';
            museumName.appendChild(sourceBadge);
            
            // Add distance if available
            if (museum.distance) {
                const distanceBadge = document.createElement('span');
                distanceBadge.className = 'distance-badge';
                distanceBadge.textContent = museum.distance;
                museumName.appendChild(distanceBadge);
            }
        }
        
        listItem.appendChild(museumName);
        
        // Primary details section (category and location)
        const primaryDetails = document.createElement('div');
        primaryDetails.className = 'primary-details';
        
        // Location (always show)
        const museumLocation = document.createElement('div');
        museumLocation.className = 'museum-details';
        museumLocation.textContent = `Location: ${museum.location}`;
        primaryDetails.appendChild(museumLocation);
        
        // Category (always show)
        const museumCategory = document.createElement('div');
        museumCategory.className = 'museum-details';
        museumCategory.textContent = `Category: ${museum.category}`;
        primaryDetails.appendChild(museumCategory);
        
        listItem.appendChild(primaryDetails);
        
        // Secondary details container
        const secondaryDetails = document.createElement('div');
        secondaryDetails.className = 'secondary-details';
        
        // Address (if available)
        if (museum.address && museum.address.trim()) {
            const museumAddress = document.createElement('div');
            museumAddress.className = 'museum-details';
            museumAddress.textContent = `Address: ${museum.address}`;
            secondaryDetails.appendChild(museumAddress);
        }
        
        // Contact (if available)
        if (museum.contact && museum.contact.trim()) {
            const museumContact = document.createElement('div');
            museumContact.className = 'museum-details';
            museumContact.textContent = `Contact: ${museum.contact}`;
            secondaryDetails.appendChild(museumContact);
        }
        
        listItem.appendChild(secondaryDetails);
        
        // Description (if available - truncated with ellipsis)
        if (museum.description && museum.description.trim()) {
            const museumDescription = document.createElement('div');
            museumDescription.className = 'museum-details description';
            
            // Truncate long descriptions
            const maxLength = 150;
            const displayDesc = museum.description.length > maxLength
                ? `${museum.description.substring(0, maxLength)}...`
                : museum.description;
                
            museumDescription.textContent = displayDesc;
            
            // Add "Read more" functionality for long descriptions
            if (museum.description.length > maxLength) {
                const readMoreLink = document.createElement('span');
                readMoreLink.className = 'read-more';
                readMoreLink.textContent = ' Read more';
                readMoreLink.addEventListener('click', (e) => {
                    e.stopPropagation();
                    museumDescription.textContent = museum.description;
                    readMoreLink.style.display = 'none';
                });
                museumDescription.appendChild(readMoreLink);
            }
            
            listItem.appendChild(museumDescription);
        }
        
        // Actions section (website links, etc.)
        const actionsSection = document.createElement('div');
        actionsSection.className = 'museum-actions';
        
        // Website link (if available)
        if (museum.website && museum.website.trim()) {
            const websiteLink = document.createElement('a');
            websiteLink.href = museum.website;
            websiteLink.target = '_blank';
            websiteLink.textContent = 'Visit Website';
            websiteLink.className = 'museum-link';
            websiteLink.addEventListener('click', (e) => e.stopPropagation());
            actionsSection.appendChild(websiteLink);
        }
        
        // Add map link based on address
        if (museum.address && museum.address.trim()) {
            const mapLink = document.createElement('a');
            const mapUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(
                `${museum.name} ${museum.address} ${museum.location}`
            )}`;
            mapLink.href = mapUrl;
            mapLink.target = '_blank';
            mapLink.textContent = 'View on Map';
            mapLink.className = 'museum-link map-link';
            mapLink.addEventListener('click', (e) => e.stopPropagation());
            actionsSection.appendChild(mapLink);
        }
        
        listItem.appendChild(actionsSection);
        
        // Add click event to expand/collapse details (optional enhancement)
        listItem.addEventListener('click', () => {
            listItem.classList.toggle('expanded');
        });
        
        return listItem;
    };

    // Main search function - now simplified to use the automatic fallback
    const performSearch = async () => {
        const searchString = searchBar.value.trim();
        const selectedCategory = categorySelect.value.toLowerCase();
        const locationString = locationInput.value.trim();
        
        // Skip if search params haven't changed and we have results
        const currentParams = { 
            query: searchString, 
            category: selectedCategory, 
            location: locationString
        };
        
        if (JSON.stringify(currentParams) === JSON.stringify(lastSearchParams) && resultsList.children.length > 0) {
            return;
        }
        
        lastSearchParams = currentParams;
        
        if (!locationString && !searchString && !selectedCategory) {
            showNoResults('Please enter a location, category, or search term');
            return;
        }
        
        showLoading();
        if (isSearching) return;
        isSearching = true;
        
        try {
            // Build the API URL with all search parameters
            let apiUrl = '../backend/get_museums.php?';
            
            if (locationString) {
                apiUrl += `location=${encodeURIComponent(locationString)}&`;
            }
            
            if (selectedCategory) {
                apiUrl += `category=${encodeURIComponent(selectedCategory)}&`;
            }
            
            if (searchString) {
                apiUrl += `query=${encodeURIComponent(searchString)}&`;
            }
            
            console.log('Searching museums:', apiUrl);
            const response = await fetch(apiUrl);
            
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            
            const data = await response.json();
            resultsList.innerHTML = '';
            
            if (data.status === 'success' && data.count > 0) {
                // Render results
                const fragment = document.createDocumentFragment();
                data.results.forEach(museum => {
                    const listItem = createMuseumListItem(museum);
                    fragment.appendChild(listItem);
                });
                resultsList.appendChild(fragment);
                
                // Show result count with source info
                const resultCount = document.createElement('div');
                resultCount.className = 'result-count';
                
                let resultText = `Found ${data.count} museum${data.count !== 1 ? 's' : ''}`;
                
                // Add note if API fallback was used
                if (data.fallback_activated) {
                    resultText += ' (new results from online search)';
                    
                    // Add helper text to explain the fallback
                    const helperText = document.createElement('div');
                    helperText.className = 'helper-text';
                    helperText.textContent = 'These museums have been added to the database for future searches.';
                    resultCount.appendChild(helperText);
                }
                
                resultCount.prepend(document.createTextNode(resultText));
                resultsList.prepend(resultCount);
            } else {
                showNoResults('No museums found matching your criteria');
            }
        } catch (error) {
            console.error('Search error:', error);
            showError('Error performing search. Please try again later.');
        } finally {
            isSearching = false;
        }
    };

    // Event listeners
    searchButton.addEventListener('click', performSearch);
    const debouncedSearch = debounce(performSearch, 300);
    
    searchBar.addEventListener('input', debouncedSearch);
    categorySelect.addEventListener('change', performSearch);
    locationInput.addEventListener('input', debouncedSearch);
    
    // Handle form submission
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            performSearch();
        });
    }

    // Initialize with message to start searching
    resultsList.innerHTML = '<li class="no-results">Enter a location, category, or museum name to begin searching</li>';
});
