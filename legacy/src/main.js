import './style.css'
import heroImg from './assets/hero.png'
import { hospitals, doctors, healthGraph } from './data/mockData.js'
import { findShortestPath } from './algorithms/dijkstra.js'
import { PriorityQueue } from './algorithms/priorityQueue.js'

const API_URL = 'http://localhost:3000/api';

const state = {
  view: 'home',
  user: { name: 'Narendra', loggedIn: true, role: 'Admin' },
  triageQueue: new PriorityQueue(),
  appointments: [],
  vitals: { glucose: '95 mg/dL', pressure: '120/80', weight: '70 kg' },
  searchQuery: '',
  managedHospitals: [],
  managedDoctors: [],
  healthGraph: {},
  alerts: [],
  loading: true
};

async function init() {
  try {
    const [hRes, dRes, gRes, aRes] = await Promise.all([
      fetch(`${API_URL}/hospitals`),
      fetch(`${API_URL}/doctors`),
      fetch(`${API_URL}/graph`),
      fetch(`${API_URL}/alerts`)
    ]);
    
    state.managedHospitals = await hRes.json();
    state.managedDoctors = await dRes.json();
    state.healthGraph = await gRes.json();
    state.alerts = await aRes.json();
    state.loading = false;
    render();
  } catch (error) {
    console.error('API Fetch failed:', error);
    state.loading = false;
    render();
  }
}

function render() {
  const app = document.querySelector('#app');
  
  // Professional Navigation
  const nav = `
    <header>
      <div class="logo-container" onclick="navigate('home')" style="cursor:pointer">
        <div class="logo-icon">🩺</div>
        <span>Antigravity Health</span>
      </div>
      <nav>
        <ul>
          <li><a href="#" onclick="navigate('home')">Home</a></li>
          <li><a href="#" onclick="navigate('emergency')">Emergency</a></li>
          <li><a href="#" onclick="navigate('doctors')">Doctors</a></li>
          <li><a href="#" onclick="navigate('alerts')">Alerts</a></li>
          <li><a href="#" onclick="navigate('profile')">Vault</a></li>
          ${state.user.role === 'Admin' ? `<li><a href="#" onclick="navigate('admin')" style="color:var(--accent); font-weight:700">Admin</a></li>` : ''}
        </ul>
      </nav>
      <div class="auth-buttons">
        ${state.user.loggedIn 
          ? `<span style="margin-right:15px; font-weight:600">Hi, ${state.user.name}</span><button class="btn" onclick="toggleAuth()">Logout</button>`
          : `<button class="btn btn-primary" onclick="toggleAuth()">Sign In</button>`
        }
      </div>
    </header>
  `;

  const footer = `
    <footer style="padding: 2rem; text-align: center; border-top: 1px solid var(--border); margin-top: auto;">
      <p>&copy; 2026 Antigravity Health Assistant. Fully Operational System.</p>
    </footer>
  `;

  let content = '';

  if (state.view === 'home') {
    content = `
      <section class="hero-section">
        <div class="hero-content">
          <h1>Your Smart Health <br><span>Assistant</span></h1>
          <p>The total healthcare ecosystem at your fingertips. From Dijkstra-powered routing to life-saving triage queues.</p>
          <div class="cta-group">
            <button class="btn btn-primary" onclick="navigate('doctors')">Fast-Track Booking</button>
            <button class="btn btn-emergency" onclick="navigate('emergency')">SOS Dashboard</button>
          </div>
        </div>
        <div class="hero-visual">
          <img src="${heroImg}" alt="Digital Health Assistant" style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
        </div>
      </section>

      <section class="features-section">
        <div class="section-title">
          <h2>Operational Intelligence</h2>
          <p>Real-time healthcare orchestration</p>
        </div>
        <div class="feature-grid">
          <div class="feature-card" onclick="navigate('emergency')">
            <div class="feature-icon">🚑</div>
            <h3>Active Emergency</h3>
            <p>Shortest hospital pathfinding active. Priority queue tracking enabled.</p>
          </div>
          <div class="feature-card" onclick="navigate('doctors')">
            <div class="feature-icon">🛡️</div>
            <h3>Specialist Network</h3>
            <p>Access 50+ verified specialists with instant digital scheduling.</p>
          </div>
          <div class="feature-card" onclick="navigate('profile')">
            <div class="feature-icon">🔒</div>
            <h3>Encrypted Vault</h3>
            <p>Your Health ID is active. Data protected with military-grade privacy.</p>
          </div>
        </div>
      </section>
    `;
  } else if (state.view === 'emergency') {
    if (state.loading) { content = '<div class="module-container"><h1>Loading Hospital Network...</h1></div>'; render(); return; }
    
    const { distances } = findShortestPath(state.healthGraph, 'User');
    const sortedHospitals = state.managedHospitals
      .filter(h => h.emergency)
      .map(h => ({ ...h, distance: distances[h.name] }))
      .sort((a, b) => a.distance - b.distance);

    content = `
      <div class="module-container">
        <h1>Emergency Response Command</h1>
        
        <div class="emergency-grid">
          <div>
            <h3><span class="pulse"></span>Optimal Routing (Dijkstra)</h3>
            <table class="data-table">
              <thead>
                <tr><th>Hospital</th><th>Est. Arrival</th><th>Status</th><th>Action</th></tr>
              </thead>
              <tbody>
                ${sortedHospitals.map(h => `
                  <tr>
                    <td><strong>${h.name}</strong></td>
                    <td><span class="badge badge-success">${h.distance} mins</span></td>
                    <td>${h.beds > 15 ? 'High Availability' : 'Low Beds'}</td>
                    <td><button class="btn btn-primary" onclick="dispatch('${h.name}')">Dispatch</button></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>

            <h3 style="margin-top: 2rem;">Current Triage Queue (Priority Sorted)</h3>
            <div id="triageDisplay">
              ${state.triageQueue.items.length === 0 
                ? '<p>Queue is empty.</p>' 
                : `<table class="data-table">
                    <thead><tr><th>Patient</th><th>Severity</th><th>Priority</th></tr></thead>
                    <tbody>
                      ${state.triageQueue.items.map(item => `
                        <tr>
                          <td>${item.patient.name}</td>
                          <td><span class="badge ${item.priority === 1 ? 'badge-danger' : 'badge-warning'}">${item.priority}</span></td>
                          <td>${item.priority === 1 ? 'Immediate' : 'Next in Line'}</td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>`
              }
            </div>
          </div>
          
          <div class="route-info">
            <h3>Admissions Desk</h3>
            <div class="form-group">
              <label>Patient ID / Name</label>
              <input type="text" class="form-input" id="patientName" placeholder="Full name">
            </div>
            <div class="form-group">
              <label>Triage Level</label>
              <select class="form-input" id="severity">
                <option value="1">1 - Life Threatening</option>
                <option value="2">2 - Urgent Case</option>
                <option value="3">3 - Stable</option>
                <option value="4">4 - Minor Routine</option>
              </select>
            </div>
            <button class="btn btn-emergency" style="width:100%" onclick="addToQueueInside()">Enroll Patient</button>
            <p style="font-size: 0.8rem; margin-top: 1rem; color: var(--text-muted);">*Severity 1 moves to the top of the queue automatically.</p>
          </div>
        </div>
      </div>
    `;
  } else if (state.view === 'doctors') {
    if (state.loading) { content = '<div class="module-container"><h1>Initializing Provider Database...</h1></div>'; render(); return; }
    
    const filteredDoctors = state.managedDoctors.filter(d => 
      d.name.toLowerCase().includes(state.searchQuery.toLowerCase()) ||
      d.specialty.toLowerCase().includes(state.searchQuery.toLowerCase())
    );

    content = `
      <div class="module-container">
        <h1>Medical Consultation Hub</h1>
        <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
          <input type="text" class="form-input" style="flex-grow: 1" placeholder="Search by doctor name or specialty..." value="${state.searchQuery}" oninput="handleSearch(this.value)">
        </div>
        
        <div class="emergency-grid">
          <div>
            <table class="data-table">
              <thead>
                <tr><th>Doctor</th><th>Specialty</th><th>Schedule</th><th>Rating</th><th>Booking</th></tr>
              </thead>
              <tbody>
                ${filteredDoctors.map(d => `
                  <tr>
                    <td><strong>${d.name}</strong></td>
                    <td><span class="badge" style="background:var(--primary-light)">${d.specialty}</span></td>
                    <td>${d.availability}</td>
                    <td>⭐ ${d.rating}</td>
                    <td><button class="btn btn-primary" onclick="bookAppointment('${d.id}')">Book</button></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
          <div class="route-info">
            <h3>Your Bookings</h3>
            ${state.appointments.length === 0 
              ? '<p>No active bookings.</p>' 
              : state.appointments.map(a => `
                  <div style="padding: 1rem; border-bottom: 1px solid var(--border)">
                    <strong>${a.doctorName}</strong><br>
                    <small>${a.date} - ${a.status}</small>
                  </div>
                `).join('')
            }
          </div>
        </div>
      </div>
    `;
  } else if (state.view === 'profile') {
    content = `
      <div class="module-container">
        <h1>Health Records Vault</h1>
        <div class="emergency-grid">
          <div class="feature-grid" style="grid-template-columns: 1fr 1fr;">
            <div class="feature-card">
              <h3>Blood Pressure</h3>
              <input type="text" class="form-input" id="v_pressure" value="${state.vitals.pressure}" onchange="updateVital('pressure', this.value)">
            </div>
            <div class="feature-card">
              <h3>Fastening Glucose</h3>
              <input type="text" class="form-input" id="v_glucose" value="${state.vitals.glucose}" onchange="updateVital('glucose', this.value)">
            </div>
          </div>
          <div class="route-info">
            <h3>Identity Verification</h3>
            <p><strong>Name:</strong> ${state.user.name}</p>
            <p><strong>Status:</strong> <span class="badge badge-success">ACTIVE</span></p>
            <hr style="margin: 1rem 0; border: 0.5px solid var(--border)">
            <p>Your data is synced with <strong>City Central General</strong> and 3 other partner hospitals.</p>
          </div>
        </div>
      </div>
    `;
  } else if (state.view === 'alerts') {
    content = `
      <div class="module-container">
        <h1>Global Drug Safety & Health Alerts</h1>
        <p style="margin-bottom: 2rem;">Real-time data stream from health agencies (openFDA Integration)</p>
        <div class="feature-grid">
          ${state.alerts.map(a => `
            <div class="feature-card">
              <span class="badge badge-danger">LATEST</span>
              <h3 style="margin: 1rem 0;">${a.title}</h3>
              <p>${a.description}</p>
              <div style="margin-top: 1rem; font-size: 0.8rem; color: var(--text-muted);">${a.timestamp}</div>
            </div>
          `).join('')}
        </div>
      </div>
    `;
  } else if (state.view === 'admin') {
    content = `
      <div class="module-container">
        <h1>Administrative Command Center</h1>
        
        <div class="feature-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 2rem;">
          <div class="feature-card">
            <h3>Active Patients</h3>
            <p style="font-size: 2rem; font-weight: 700;">${state.triageQueue.items.length}</p>
          </div>
          <div class="feature-card">
            <h3>Total Beds</h3>
            <p style="font-size: 2rem; font-weight: 700;">${state.managedHospitals.reduce((acc, h) => acc + h.beds, 0)}</p>
          </div>
          <div class="feature-card">
            <h3>Appointments</h3>
            <p style="font-size: 2rem; font-weight: 700;">${state.appointments.length}</p>
          </div>
        </div>

        <div class="emergency-grid">
          <div>
            <h3>Hospital Resource Management</h3>
            <table class="data-table">
              <thead>
                <tr><th>Hospital</th><th>Type</th><th>Location</th><th>Beds</th><th>Status</th></tr>
              </thead>
              <tbody>
                ${state.managedHospitals.map(h => `
                  <tr>
                    <td><strong>${h.name}</strong></td>
                    <td>${h.type}</td>
                    <td>${h.location}</td>
                    <td>
                      <div style="display:flex; align-items:center; gap:0.5rem">
                        <input type="number" value="${h.beds}" style="width:60px" class="form-input" onchange="updateHospitalBeds('${h.id}', this.value)">
                      </div>
                    </td>
                    <td><span class="badge ${h.beds > 10 ? 'badge-success' : 'badge-danger'}">${h.beds > 10 ? 'Stable' : 'Critical'}</span></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
          
          <div class="route-info">
            <h3>Triage Operations</h3>
            ${state.triageQueue.items.length === 0 
              ? '<p>No patients awaiting triage.</p>' 
              : `
                <div style="margin-bottom: 1rem;">
                  <strong>Next Patient:</strong> ${state.triageQueue.peek().patient.name}
                  <span class="badge ${state.triageQueue.peek().priority === 1 ? 'badge-danger' : 'badge-warning'}">P${state.triageQueue.peek().priority}</span>
                </div>
                <button class="btn btn-primary" style="width:100%" onclick="processTriage()">Process Next Patient</button>
              `
            }
            <hr style="margin: 1.5rem 0; border: 0.5px solid var(--border)">
            <h3>System Health</h3>
            <p><small>Database Latency: 12ms</small></p>
            <p><small>Dijkstra Engine: Active</small></p>
          </div>
        </div>
      </div>
    `;
  }

  app.innerHTML = nav + content + footer;
}

// Global Operations
window.navigate = (view) => { state.view = view; render(); };
window.toggleAuth = () => { state.user.loggedIn = !state.user.loggedIn; render(); };
window.handleSearch = (q) => { state.searchQuery = q; render(); };

window.addToQueueInside = () => {
  const name = document.querySelector('#patientName').value;
  const severity = parseInt(document.querySelector('#severity').value);
  if (!name) return alert('Enter patient name');
  state.triageQueue.enqueue({ name }, severity);
  render();
};

window.bookAppointment = (id) => {
  const doc = state.managedDoctors.find(d => d.id === id);
  state.appointments.push({
    doctorName: doc.name,
    date: new Date().toLocaleDateString(),
    status: 'Confirmed'
  });
  alert(`Appointment confirmed with ${doc.name}`);
  render();
};

window.updateVital = (key, val) => {
  state.vitals[key] = val;
  console.log(`Vital ${key} updated to ${val}`);
};

window.dispatch = (host) => { alert(`Emergency Response Protocol Initialized for ${host}. Routing path sent to ambulance.`); };

window.updateHospitalBeds = (id, newCount) => {
  const hospital = state.managedHospitals.find(h => h.id === id);
  if (hospital) {
    hospital.beds = parseInt(newCount);
    console.log(`Updated ${hospital.name} to ${newCount} beds`);
    render();
  }
};

window.processTriage = () => {
  const processed = state.triageQueue.dequeue();
  alert(`Patient ${processed.patient.name} has been admitted and removed from queue.`);
  render();
};

// Run
init();
