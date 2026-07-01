

const API_BASE = 'api'; 

async function apiFetch(endpoint, options = {}) {
  try {
    const res = await fetch(`${API_BASE}/${endpoint}`, {
      headers: { 'Content-Type': 'application/json' },
      ...options,
    });
    const json = await res.json();
    if (!json.success) throw new Error(json.error || 'API error');
    return json.data;
  } catch (err) {
    console.error(`[API] ${endpoint}:`, err.message);
    throw err;
  }
}

async function fetchProperties(filters = {}) {
    const params = new URLSearchParams();
    if (filters.city)         params.append('city',         filters.city);
    if (filters.type)         params.append('type',         filters.type);
    if (filters.listing_type) params.append('listing_type', filters.listing_type);
    if (filters.min_price)    params.append('min_price',    filters.min_price);
    if (filters.max_price)    params.append('max_price',    filters.max_price);
    if (filters.bedrooms)     params.append('bedrooms',     filters.bedrooms);
    if (filters.sort)         params.append('sort',         filters.sort);

    const response = await fetch('api/properties.php?' + params.toString());
    if (!response.ok) throw new Error('Failed to fetch properties');
    return await response.json();
}

async function fetchFeaturedProperties() {
    const response = await fetch('api/properties.php?action=featured');
    if (!response.ok) throw new Error('Failed to fetch featured properties');
    return await response.json();
}

async function fetchProperty(id) {
    const response = await fetch('api/properties.php?id=' + id);
    if (!response.ok) throw new Error('Property not found');
    return await response.json();
}


async function fetchAgents() {
    const response = await fetch('api/agents.php');
    if (!response.ok) throw new Error('Failed to fetch agents');
    return await response.json();
}

async function fetchAgent(id) {
    const response = await fetch('api/agents.php?id=' + id);
    if (!response.ok) throw new Error('Agent not found');
    return await response.json();
}

function adaptAgent(raw) {
    return {
        id:              raw.id,
        name:            raw.name,
        email:           raw.email,
        phone:           raw.phone,
        photoUrl:        raw.photoUrl,
        bio:             raw.bio,
        specialties:     raw.specialties     || raw.specializations || [],
        specializations: raw.specializations || raw.specialties     || [],
        rating:          raw.rating,
        reviewCount:     raw.reviewCount,
        propertiesCount: raw.propertiesCount,
        location:        raw.location || 'Johannesburg',
        yearsExperience: raw.yearsExperience || 0,
    };
}


/**
 * Login — saves user + token to localStorage on success.
 * @returns {Object} { user, token }
 */
async function loginUser(email, password) {
    const response = await fetch('api/auth.php?action=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Login failed');
    localStorage.setItem('token', data.token);
    localStorage.setItem('user', JSON.stringify(data.user));
    return data;
}

/**
 * Register — saves user + token to localStorage on success.
 */
async function registerUser(firstName, lastName, email, password, phone = '') {
    const response = await fetch('api/auth.php?action=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ firstName, lastName, email, password, phone })
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Registration failed');
    localStorage.setItem('token', data.token);
    localStorage.setItem('user', JSON.stringify(data.user));
    return data;
}


async function fetchInquiries() {
    const response = await fetch('api/inquiries.php');
    if (!response.ok) throw new Error('Failed to fetch inquiries');
    return await response.json();
}

async function submitInquiry(data) {
    const response = await fetch('api/inquiries.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Failed to submit inquiry');
    return result;
}

async function resolveInquiry(id) {
    const response = await fetch(`api/inquiries.php?action=resolve&id=${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' }
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Failed to resolve inquiry');
    return result;
}

async function deleteInquiryAPI(id) {
    const response = await fetch(`api/inquiries.php?id=${id}`, {
        method: 'DELETE'
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Failed to delete inquiry');
    return result;
}


/**
 * Schedule a property viewing.
 * @param {Object} payload - { property_id, agent_id, viewing_date, viewing_time, notes, user_id? }
 */
async function scheduleViewing(payload) {
  return apiFetch('viewings.php', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}

async function fetchViewings(filters = {}) {
  const params = new URLSearchParams(
    Object.fromEntries(Object.entries(filters).filter(([, v]) => v))
  );
  return apiFetch(`viewings.php?${params}`);
}

async function updateViewing(id, status) {
  return apiFetch(`viewings.php?id=${id}`, {
    method: 'PUT',
    body: JSON.stringify({ status }),
  });
}

async function fetchAdminStats() {
    const response = await fetch('api/admin.php?action=stats');
    if (!response.ok) throw new Error('Failed to fetch stats');
    return await response.json();
}

async function fetchAdminUsers() {
    const response = await fetch('api/admin.php?action=users');
    if (!response.ok) throw new Error('Failed to fetch users');
    return await response.json();
}

async function createAdminUser(data) {
    const response = await fetch('api/admin.php?action=users', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Failed to create user');
    return result;
}

async function updateAdminUser(id, data) {
    const response = await fetch(`api/admin.php?action=users&id=${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Failed to update user');
    return result;
}

async function deleteAdminUser(id) {
    const response = await fetch(`api/admin.php?action=users&id=${id}`, {
        method: 'DELETE'
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Failed to delete user');
    return result;
}


function adaptProperty(dbProp) {
    if (!dbProp) return null;

    let flatImages = [];
    if (Array.isArray(dbProp.images)) {
        flatImages = dbProp.images.map(img => (typeof img === 'string' ? img : img.image_url)).filter(Boolean);
    }
    if (flatImages.length === 0) {
        flatImages = ['images/properties/placeholder.jpg'];
    }

    let flatAmenities = [];
    if (Array.isArray(dbProp.amenities)) {
        flatAmenities = dbProp.amenities.map(am => (typeof am === 'string' ? am : am.name)).filter(Boolean);
    }

    return {
        id: parseInt(dbProp.id ?? dbProp.property_id),
        title: dbProp.title,
        description: dbProp.description,
        price: parseFloat(dbProp.price),
        address: dbProp.address,
        city: dbProp.city,
        state: dbProp.state,
        zipCode: dbProp.zip_code,
        type: dbProp.type_name || dbProp.type || 'Property', 
        listingType: dbProp.listing_type, 
        status: dbProp.status,
        bedrooms: parseInt(dbProp.bedrooms),
        bathrooms: parseFloat(dbProp.bathrooms),
        area: parseInt(dbProp.area_sqft), 
        images: flatImages, 
        amenities: flatAmenities,
        yearBuilt: parseInt(dbProp.year_built),
        agent: {
            first_name: dbProp.agent_first_name,
            last_name: dbProp.agent_last_name,
            email: dbProp.agent_email,
            phone: dbProp.agent_phone,
            profile_image: dbProp.agent_photo,
            rating: dbProp.agent_rating,
            review_count: dbProp.agent_total_sales 
        }
    };
}

function adaptAgent(dbAgent) {
    if (!dbAgent) return null;
    const firstName = dbAgent.firstName || dbAgent.first_name || (dbAgent.name ? dbAgent.name.split(' ')[0] : '');
    const lastName  = dbAgent.lastName  || dbAgent.last_name  || (dbAgent.name ? dbAgent.name.split(' ').slice(1).join(' ') : '');
    const fullName  = dbAgent.name || `${firstName} ${lastName}`.trim();
    if (!firstName && !fullName) return null;

    const specialties = dbAgent.specializations || dbAgent.specialties || [];
    const photo       = dbAgent.photoUrl || dbAgent.profile_image || dbAgent.photo_url || 'images/agents/default-agent.jpg';
    const location    = dbAgent.location || '';
    const yearsExp    = dbAgent.yearsExperience || dbAgent.years_experience || 0;
    const rating      = dbAgent.rating ? parseFloat(dbAgent.rating).toFixed(1) : '5.0';

    return {
        id:              dbAgent.id,
        name:            fullName,
        firstName:       firstName,
        lastName:        lastName,
        email:           dbAgent.email,
        phone:           dbAgent.phone || 'No phone provided',
        location:        location,

      
        image:           photo,
        photoUrl:        photo,

        title:           dbAgent.title || dbAgent.tagline || dbAgent.role || '',
        tagline:         dbAgent.title || dbAgent.tagline || dbAgent.role || '',

        listings:        dbAgent.activeListings    || dbAgent.active_listings    || dbAgent.propertiesCount || 0,
        soldProperties:  dbAgent.propertiesSold    || dbAgent.properties_sold    || dbAgent.reviewCount     || 0,
        experience:      yearsExp,
        yearsExperience: yearsExp,
        propertiesCount: dbAgent.propertiesCount   || 0,
        reviewCount:     dbAgent.reviewCount       || dbAgent.review_count       || 0,

     
        specialties:     specialties,
        specializations: specialties,

      
        bio:             dbAgent.bio || '',
        licenseNo:       dbAgent.licenseNo || dbAgent.license_no || '',

        
        rating:          rating,
    };
}

async function initHomePage() {
  try {
    const raw = await fetchFeaturedProperties();
    const featured = raw.map(adaptProperty);
    const grid = document.getElementById('featured-properties');
    if (grid) {
      grid.innerHTML = featured.map(createPropertyCard).join('');
    }
  } catch {
    // Fallback: use static data
    const grid = document.getElementById('featured-properties');
    if (grid && typeof getFeaturedProperties === 'function') {
      grid.innerHTML = getFeaturedProperties().map(createPropertyCard).join('');
    }
  }
}

/**
 * properties.html — load and render property listings.
 * @param {Object} filters
 */
async function initPropertiesPage(filters = {}) {
  try {
    const raw  = await fetchProperties(filters);
    return raw.map(adaptProperty);
  } catch {
    return typeof filterProperties === 'function'
      ? filterProperties(filters)
      : [];
  }
}

/**
 * agents.html — load all agents from DB.
 */
async function initAgentsPage() {
  try {
    const raw = await fetchAgents();
    return raw.map(adaptAgent);
  } catch {
    return typeof agents !== 'undefined' ? agents : [];
  }
}

/**
 * admin.html — load dashboard stats.
 */
async function initAdminDashboard() {
  try {
    const stats = await fetchAdminStats();

    const set = (id, val) => {
      const el = document.getElementById(id);
      if (el) el.textContent = val;
    };

    set('totalProperties', stats.total_properties);
    set('totalUsers',      stats.total_users);
    set('totalInquiries',  stats.new_inquiries);
    set('totalRevenue',    'R' + Number(stats.total_portfolio_value).toLocaleString());

    return stats;
  } catch (err) {
    console.warn('Admin stats: using static data fallback.', err.message);
    return null;
  }
}
