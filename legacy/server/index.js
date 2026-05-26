import express from 'express';
import cors from 'cors';

const app = express();
const PORT = 3000;

app.use(cors());
app.use(express.json());

// Mock Database (moved from frontend)
const hospitals = [
  { id: 'h1', name: 'City Central General', beds: 45, emergency: true, type: 'Public', location: 'Downtown' },
  { id: 'h2', name: 'St. Mary Specialized', beds: 12, emergency: true, type: 'Private', location: 'Westside' },
  { id: 'h3', name: 'Apollo Health Hub', beds: 80, emergency: true, type: 'Multi-Specialty', location: 'North District' },
  { id: 'h4', name: 'Green Valley Clinic', beds: 5, emergency: false, type: 'Clinic', location: 'East Suburb' },
];

const doctors = [
  { id: 'd1', name: 'Dr. Sarah Wilson', specialty: 'Cardiology', availability: 'Mon-Fri', rating: 4.9 },
  { id: 'd2', name: 'Dr. Michael Chen', specialty: 'Neurology', availability: 'Tue-Sat', rating: 4.8 },
  { id: 'd3', name: 'Dr. Elena Rodriguez', specialty: 'Pediatrics', availability: 'Mon-Thu', rating: 4.7 },
  { id: 'd4', name: 'Dr. James Thorne', specialty: 'Orthopedics', availability: 'Wed-Sun', rating: 4.9 },
];

const healthGraph = {
  'User': { 'City Central General': 5, 'St. Mary Specialized': 12, 'Apollo Health Hub': 18 },
  'City Central General': { 'User': 5, 'St. Mary Specialized': 8, 'Apollo Health Hub': 10, 'Green Valley Clinic': 15 },
  'St. Mary Specialized': { 'User': 12, 'City Central General': 8, 'Green Valley Clinic': 7 },
  'Apollo Health Hub': { 'User': 18, 'City Central General': 10, 'Green Valley Clinic': 20 },
  'Green Valley Clinic': { 'City Central General': 15, 'St. Mary Specialized': 7, 'Apollo Health Hub': 20 }
};

// Endpoints
app.get('/api/hospitals', (req, res) => res.json(hospitals));
app.get('/api/doctors', (req, res) => res.json(doctors));
app.get('/api/graph', (req, res) => res.json(healthGraph));

// Endpoint for drug alerts (Proxied from openFDA or simplified)
app.get('/api/alerts', async (req, res) => {
  try {
    // Simulating a real external API call or proxying openFDA
    const response = await fetch('https://api.fda.gov/drug/event.json?limit=5');
    const data = await response.json();
    const alerts = data.results.map((r, i) => ({
      id: i,
      title: 'Recent FDA Event',
      description: r.patient.reaction[0].reactionmeddrapt || 'Safety monitoring in progress',
      timestamp: new Date().toLocaleDateString()
    }));
    res.json(alerts);
  } catch (error) {
    res.json([
      { id: 1, title: 'Network Advisory', description: 'Healthcare data syncing active.', timestamp: new Date().toLocaleDateString() }
    ]);
  }
});

app.listen(PORT, () => {
  console.log(`Healthcare Backend running at http://localhost:${PORT}`);
});
