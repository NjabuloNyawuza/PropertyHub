

const agents = [
  {
    id: 1,
    firstName: "Sarah",
    lastName: "Johnson",
    name: "Nomsa Dlamini",
    email: "sarah.johnson@propertyhub.com",
    phone: "+27 11 234 5678",
    image: "../images/agents/sarah-johnson.jpg",
    photoUrl: "../images/agents/sarah-johnson.jpg",
    title: "Senior Real Estate Agent",
    location: "Sandton, Gauteng",
    bio: "With over 10 years of experience in luxury real estate across Gauteng, Nomsa specialises in high-end properties and exceptional client service.",
    licenseNo: "RE-2024-1234",
    specialization: "Luxury Homes",
    specialties: ["Luxury Homes", "Waterfront", "Investment Properties"],
    yearsExperience: 10,
    experience: 10,
    rating: 4.9,
    totalSales: 156,
    listings: 24,
    soldProperties: 156
  },
  {
    id: 2,
    firstName: "Michael",
    lastName: "Chen",
    name: "Sipho Ndlovu",
    email: "michael.chen@propertyhub.com",
    phone: "+27 21 345 6789",
    image: "../images/agents/michael-chen.jpg",
    photoUrl: "../images/agents/michael-chen.jpg",
    title: "Residential Specialist",
    location: "Cape Town, Western Cape",
    bio: "Sipho is a dedicated real estate professional with expertise in residential properties and first-time home buyers across the Western Cape.",
    licenseNo: "RE-2024-2345",
    specialization: "Residential",
    specialties: ["Residential", "First-Time Buyers", "Relocation"],
    yearsExperience: 7,
    experience: 7,
    rating: 4.8,
    totalSales: 98,
    listings: 18,
    soldProperties: 98
  },
  {
    id: 3,
    firstName: "Emily",
    lastName: "Rodriguez",
    name: "Ayanda Khumalo",
    email: "emily.rodriguez@propertyhub.com",
    phone: "+27 31 456 7890",
    image: "../images/agents/emily-rodriguez.jpg",
    photoUrl: "../images/agents/emily-rodriguez.jpg",
    title: "Investment Property Expert",
    location: "Durban, KwaZulu-Natal",
    bio: "Emily brings creativity and market insight to every transaction, specializing in urban condos and investment properties.",
    licenseNo: "RE-2024-3456",
    specialization: "Condos & Investments",
    specialties: ["Condos", "Investment Properties", "Urban Living"],
    yearsExperience: 5,
    experience: 5,
    rating: 4.7,
    totalSales: 72,
    listings: 15,
    soldProperties: 72
  }
];

const properties = [
  {
    id: 1,
    title: "Modern Luxury Villa with Pool",
    description: "Stunning contemporary villa featuring open floor plan, floor-to-ceiling windows, and resort-style pool.",
    price: 1250000,
    bedrooms: 5,
    bathrooms: 4,
    areaSqft: 4500,
    address: "12 Rivonia Road",
    city: "Sandton",
    state: "Gauteng",
    zipCode: "2196",
    propertyType: "house",
    listingType: "sale",
    status: "active",
    featured: true,
    yearBuilt: 2022,
    images: [
      "../images/properties/luxury-estate-1.jpg",
      "../images/properties/beachfront-1.jpg",
      "../images/properties/luxury-rental-1.jpg"
    ],
    amenities: ["Swimming Pool", "Smart Home", "Home Theater", "Wine Cellar", "3-Car Garage"],
    agent: agents[0],
    createdAt: "2024-01-15"
  },
  {
    id: 2,
    title: "City Bowl Penthouse with Mountain Views",
    description: "Exclusive penthouse living in the heart of downtown. This stunning 3-bedroom residence offers breathtaking city views.",
    price: 895000,
    bedrooms: 3,
    bathrooms: 3,
    areaSqft: 2800,
    address: "1 Buitenkant Street, PH1",
    city: "Cape Town",
    state: "Western Cape",
    zipCode: "8001",
    propertyType: "condo",
    listingType: "sale",
    status: "active",
    featured: true,
    yearBuilt: 2021,
    images: [
      "../images/properties/downtown-condo-1.jpg",
      "../images/properties/apartment-1.jpg",
      "../images/properties/luxury-rental-1.jpg"
    ],
    amenities: ["Concierge", "Rooftop Pool", "Fitness Center", "Private Terrace", "Parking"],
    agent: agents[2],
    createdAt: "2024-01-20"
  },
  {
    id: 3,
    title: "Charming Highveld Family Home",
    description: "Beautiful colonial-style home in sought-after neighborhood. Features spacious rooms and hardwood floors throughout.",
    price: 485000,
    bedrooms: 4,
    bathrooms: 2,
    areaSqft: 2400,
    address: "45 Jan Smuts Avenue",
    city: "Johannesburg",
    state: "Gauteng",
    zipCode: "2132",
    propertyType: "house",
    listingType: "sale",
    status: "active",
    featured: true,
    yearBuilt: 1985,
    images: [
      "../images/properties/family-home-1.jpg",
      "../images/properties/starter-home-1.jpg",
      "../images/properties/townhouse-1.jpg"
    ],
    amenities: ["Hardwood Floors", "Fireplace", "Large Backyard", "Garage", "Central AC"],
    agent: agents[1],
    createdAt: "2024-02-01"
  },
  {
    id: 4,
    title: "Cozy Studio Apartment - Great Location",
    description: "Bright and modern studio in prime location. Walking distance to shops, restaurants, and public transit.",
    price: 1800,
    bedrooms: 0,
    bathrooms: 1,
    areaSqft: 550,
    address: "21 Church Street, Unit 5B",
    city: "Stellenbosch",
    state: "Western Cape",
    zipCode: "7600",
    propertyType: "apartment",
    listingType: "rent",
    status: "active",
    featured: false,
    yearBuilt: 2018,
    images: [
      "../images/properties/apartment-1.jpg",
      "../images/properties/downtown-condo-1.jpg"
    ],
    amenities: ["In-Unit Laundry", "Gym Access", "Rooftop Deck", "Pet Friendly"],
    agent: agents[2],
    createdAt: "2024-02-10"
  },
  {
    id: 5,
    title: "Spacious Townhouse with Modern Updates",
    description: "Recently renovated townhouse with contemporary finishes. Open concept living area, gourmet kitchen, and private patio.",
    price: 375000,
    bedrooms: 3,
    bathrooms: 2,
    areaSqft: 1850,
    address: "78 Church Street",
    city: "Pretoria",
    state: "Gauteng",
    zipCode: "0002",
    propertyType: "townhouse",
    listingType: "sale",
    status: "active",
    featured: false,
    yearBuilt: 2015,
    images: [
      "../images/properties/townhouse-1.jpg",
      "../images/properties/family-home-1.jpg"
    ],
    amenities: ["Attached Garage", "Private Patio", "Community Pool", "Modern Kitchen"],
    agent: agents[1],
    createdAt: "2024-02-15"
  },
  {
    id: 6,
    title: "Beachfront Luxury Apartment",
    description: "Experience waterfront living at its finest. This elegant 2-bedroom condo features stunning ocean views.",
    price: 725000,
    bedrooms: 2,
    bathrooms: 2,
    areaSqft: 1600,
    address: "5 Lighthouse Road, Unit 1205",
    city: "Umhlanga",
    state: "KwaZulu-Natal",
    zipCode: "4320",
    propertyType: "condo",
    listingType: "sale",
    status: "active",
    featured: true,
    yearBuilt: 2020,
    images: [
      "../images/properties/beachfront-1.jpg",
      "../images/properties/luxury-estate-1.jpg"
    ],
    amenities: ["Ocean Views", "Pool & Spa", "Fitness Center", "Concierge", "Secure Parking"],
    agent: agents[0],
    createdAt: "2024-02-20"
  },
  {
    id: 7,
    title: "Winelands Retreat Cottage",
    description: "Escape to this beautiful mountain cabin with stunning views. Features vaulted ceilings with exposed beams.",
    price: 295000,
    bedrooms: 2,
    bathrooms: 1,
    areaSqft: 1200,
    address: "16 Huguenot Road",
    city: "Franschhoek",
    state: "Western Cape",
    zipCode: "7690",
    propertyType: "house",
    listingType: "sale",
    status: "active",
    featured: false,
    yearBuilt: 2010,
    images: [
      "../images/properties/land-1.jpg",
      "../images/properties/family-home-1.jpg"
    ],
    amenities: ["Mountain Views", "Fireplace", "Wraparound Deck", "Hiking Trails"],
    agent: agents[1],
    createdAt: "2024-03-01"
  },
  {
    id: 8,
    title: "Prime Commercial Space",
    description: "Excellent commercial opportunity in high-traffic area. 3,000 sq ft of flexible space ideal for retail or office.",
    price: 550000,
    bedrooms: 0,
    bathrooms: 2,
    areaSqft: 3000,
    address: "9 Bolton Road",
    city: "Rosebank",
    state: "Gauteng",
    zipCode: "2196",
    propertyType: "commercial",
    listingType: "sale",
    status: "active",
    featured: false,
    yearBuilt: 2005,
    images: [
      "../images/properties/commercial-1.jpg",
      "../images/properties/downtown-condo-1.jpg"
    ],
    amenities: ["High Visibility", "Ample Parking", "Updated HVAC", "ADA Compliant"],
    agent: agents[0],
    createdAt: "2024-03-05"
  },
  {
    id: 9,
    title: "Modern 2BR Apartment - Pet Friendly",
    description: "Stylish 2-bedroom apartment in vibrant neighborhood. Features open layout and stainless steel appliances.",
    price: 2400,
    bedrooms: 2,
    bathrooms: 1,
    areaSqft: 950,
    address: "33 Gillespie Street, Unit 3A",
    city: "Durban",
    state: "KwaZulu-Natal",
    zipCode: "4001",
    propertyType: "apartment",
    listingType: "rent",
    status: "active",
    featured: false,
    yearBuilt: 2019,
    images: [
      "../images/properties/apartment-1.jpg",
      "../images/properties/luxury-rental-1.jpg"
    ],
    amenities: ["Pet Friendly", "In-Unit Laundry", "Rooftop Terrace", "Fitness Center"],
    agent: agents[2],
    createdAt: "2024-03-10"
  }
];

const propertyTypeOptions = [
  { value: "house", label: "House" },
  { value: "apartment", label: "Apartment" },
  { value: "condo", label: "Condo" },
  { value: "townhouse", label: "Townhouse" },
  { value: "land", label: "Land" },
  { value: "commercial", label: "Commercial" }
];

// Utility Functions
function formatPrice(price, listingType) {
  const formatted = price.toLocaleString('en-ZA', {
    style: 'currency',
    currency: 'ZAR',
    maximumFractionDigits: 0
  });
  return listingType === 'rent' ? `${formatted}/mo` : formatted;
}

function getPropertyById(id) {
  return properties.find(p => p.id === parseInt(id));
}

function getAgentById(id) {
  return agents.find(a => a.id === parseInt(id));
}

function getFeaturedProperties() {
  return properties.filter(p => p.featured);
}

function filterProperties(filters) {
  let result = [...properties];
  
  if (filters.location) {
    const search = filters.location.toLowerCase();
    result = result.filter(p => 
      p.city.toLowerCase().includes(search) ||
      p.state.toLowerCase().includes(search) ||
      p.address.toLowerCase().includes(search) ||
      p.zipCode.includes(search)
    );
  }
  
  if (filters.propertyType) {
    result = result.filter(p => p.propertyType === filters.propertyType);
  }
  
  if (filters.listingType) {
    result = result.filter(p => p.listingType === filters.listingType);
  }
  
  if (filters.minPrice) {
    result = result.filter(p => p.price >= parseInt(filters.minPrice));
  }
  
  if (filters.maxPrice) {
    result = result.filter(p => p.price <= parseInt(filters.maxPrice));
  }
  
  if (filters.bedrooms) {
    const beds = parseInt(filters.bedrooms);
    if (beds === 4) {
      result = result.filter(p => p.bedrooms >= 4);
    } else {
      result = result.filter(p => p.bedrooms === beds);
    }
  }
  
  return result;
}

function sortProperties(properties, sortBy) {
  const sorted = [...properties];
  
  switch (sortBy) {
    case 'price-low':
      sorted.sort((a, b) => a.price - b.price);
      break;
    case 'price-high':
      sorted.sort((a, b) => b.price - a.price);
      break;
    case 'newest':
      sorted.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
      break;
    case 'oldest':
      sorted.sort((a, b) => new Date(a.createdAt) - new Date(b.createdAt));
      break;
  }
  
  return sorted;
}

function createPropertyCard(property) {
  const priceDisplay = formatPrice(property.price, property.listingType);
  const badgeClass = property.listingType === 'sale' ? 'badge-sale' : 'badge-rent';
  const badgeText = property.listingType === 'sale' ? 'For Sale' : 'For Rent';
  
  return `
    <article class="property-card">
      <a href="property-detail.html?id=${property.id}">
        <div class="property-card-image">
          <img src="${property.images[0]}" alt="${property.title}" loading="lazy">
          <span class="property-card-badge ${badgeClass}">${badgeText}</span>
          <button class="property-card-favorite" id="fav-btn-${property.id}" onclick="event.preventDefault(); toggleFavorite(${property.id})" title="${isFavorite(property.id) ? 'Remove from favourites' : 'Save to favourites'}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="${isFavorite(property.id) ? '#e74c3c' : 'none'}" stroke="${isFavorite(property.id) ? '#e74c3c' : 'currentColor'}" stroke-width="2">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
          </button>
        </div>
        <div class="property-card-content">
          <p class="property-card-price">${priceDisplay}</p>
          <h3 class="property-card-title">${property.title}</h3>
          <p class="property-card-location">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
            ${property.city}, ${property.state}
          </p>
          <div class="property-card-features">
            <span class="property-card-feature">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 22v-2a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2"></path>
                <path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6"></path>
                <path d="M3 12V6a2 2 0 0 1 2-2h6"></path>
                <rect x="7" y="2" width="8" height="5" rx="1"></rect>
              </svg>
              ${property.bedrooms} ${property.bedrooms === 1 ? 'Bed' : 'Beds'}
            </span>
            <span class="property-card-feature">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 6l6 0"></path>
                <path d="M4 10l16 0"></path>
                <path d="M4 14l16 0"></path>
                <path d="M9 18l6 0"></path>
              </svg>
              ${property.bathrooms} ${property.bathrooms === 1 ? 'Bath' : 'Baths'}
            </span>
            <span class="property-card-feature">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
              </svg>
              ${(property.areaSqft || property.area || 0).toLocaleString()} sqft
            </span>
          </div>
        </div>
      </a>
    </article>
  `;
}

function createAgentCard(agent) {
  return `
    <article class="agent-detail-card">
      <div class="agent-detail-image">
        <img src="${agent.image}" alt="${agent.name}" loading="lazy">
        <span class="agent-detail-rating">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
          </svg>
          ${agent.rating}
        </span>
      </div>
      <div class="agent-detail-content">
        <h3 class="agent-detail-name">${agent.name}</h3>
        <p class="agent-detail-title">${agent.title}</p>
        <p class="agent-detail-location">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
          </svg>
          ${agent.location}
        </p>
        <div class="agent-stats">
          <div class="agent-stat-item">
            <p class="agent-stat-value">${agent.listings}</p>
            <p class="agent-stat-label">Listings</p>
          </div>
          <div class="agent-stat-item">
            <p class="agent-stat-value">${agent.soldProperties}</p>
            <p class="agent-stat-label">Sold</p>
          </div>
          <div class="agent-stat-item">
            <p class="agent-stat-value">${agent.experience}yr</p>
            <p class="agent-stat-label">Exp</p>
          </div>
        </div>
        <div class="agent-specialties">
          ${agent.specialties.slice(0, 3).map(s => `<span class="badge badge-secondary">${s}</span>`).join('')}
        </div>
        <div class="agent-detail-actions">
          <a href="tel:${agent.phone}" class="btn btn-outline btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            Call
          </a>
          <a href="mailto:${agent.email}" class="btn btn-outline btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            Email
          </a>
          <a href="agent-detail.html?id=${agent.id}" class="btn btn-primary btn-sm">Profile</a>
        </div>
      </div>
    </article>
  `;
}

function toggleFavorite(propertyId) {
  let favorites = JSON.parse(localStorage.getItem('ph_favourites') || '[]');
  const index = favorites.indexOf(propertyId);
  const adding = index === -1;

  if (adding) {
    favorites.push(propertyId);
  } else {
    favorites.splice(index, 1);
  }
  localStorage.setItem('ph_favourites', JSON.stringify(favorites));

  const btn = document.getElementById('fav-btn-' + propertyId);
  if (btn) {
    const svg = btn.querySelector('svg');
    svg.setAttribute('fill',   adding ? '#e74c3c' : 'none');
    svg.setAttribute('stroke', adding ? '#e74c3c' : 'currentColor');
    btn.title = adding ? 'Remove from favourites' : 'Save to favourites';
  }

  const user = getCurrentUser();
  if (user && user.id) {
    fetch('api/favourites.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ user_id: user.id, property_id: propertyId })
    }).catch(() => {}); 
  }
}

function isFavorite(propertyId) {
  const favorites = JSON.parse(localStorage.getItem('ph_favourites') || '[]');
  return favorites.includes(propertyId);
}

function getCurrentUser() {
  const user = localStorage.getItem('user');
  return user ? JSON.parse(user) : null;
}

function isLoggedIn() {
  return getCurrentUser() !== null;
}

function isAdmin() {
  const user = getCurrentUser();
  return user && user.role === 'admin';
}

function logout() {
  localStorage.removeItem('user');
  window.location.href = 'login.html';
}


function toggleMobileMenu() {
  const menu = document.getElementById('mobile-menu');
  if (menu) {
    menu.classList.toggle('open');
  }
}

function closeMobileMenu() {
  const menu = document.getElementById('mobile-menu');
  if (menu) {
    menu.classList.remove('open');
  }
}


if (typeof module !== 'undefined' && module.exports) {
  module.exports = {
    agents,
    properties,
    propertyTypeOptions,
    formatPrice,
    getPropertyById,
    getAgentById,
    getFeaturedProperties,
    filterProperties,
    sortProperties,
    createPropertyCard,
    createAgentCard
  };
}
