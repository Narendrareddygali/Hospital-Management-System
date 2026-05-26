export const hospitals = [
  { id: 'h1', name: 'City Central General', beds: 45, emergency: true, type: 'Public', location: 'Downtown' },
  { id: 'h2', name: 'St. Mary Specialized', beds: 12, emergency: true, type: 'Private', location: 'Westside' },
  { id: 'h3', name: 'Apollo Health Hub', beds: 80, emergency: true, type: 'Multi-Specialty', location: 'North District' },
  { id: 'h4', name: 'Green Valley Clinic', beds: 5, emergency: false, type: 'Clinic', location: 'East Suburb' },
];

export const doctors = [
  { id: 'd1', name: 'Dr. Sarah Wilson', specialty: 'Cardiology', availability: 'Mon-Fri', rating: 4.9 },
  { id: 'd2', name: 'Dr. Michael Chen', specialty: 'Neurology', availability: 'Tue-Sat', rating: 4.8 },
  { id: 'd3', name: 'Dr. Elena Rodriguez', specialty: 'Pediatrics', availability: 'Mon-Thu', rating: 4.7 },
  { id: 'd4', name: 'Dr. James Thorne', specialty: 'Orthopedics', availability: 'Wed-Sun', rating: 4.9 },
];

export const healthGraph = {
  'User': { 'City Central General': 5, 'St. Mary Specialized': 12, 'Apollo Health Hub': 18 },
  'City Central General': { 'User': 5, 'St. Mary Specialized': 8, 'Apollo Health Hub': 10, 'Green Valley Clinic': 15 },
  'St. Mary Specialized': { 'User': 12, 'City Central General': 8, 'Green Valley Clinic': 7 },
  'Apollo Health Hub': { 'User': 18, 'City Central General': 10, 'Green Valley Clinic': 20 },
  'Green Valley Clinic': { 'City Central General': 15, 'St. Mary Specialized': 7, 'Apollo Health Hub': 20 }
};
