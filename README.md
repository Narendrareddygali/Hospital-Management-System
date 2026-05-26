# 🏥 Smart Healthcare Dashboard

> A full-stack Laravel MVC web application for hospital management, emergency routing, doctor booking, drug safety alerts, and patient triage — powered by real graph algorithms.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)
![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?style=flat&logo=vite)
![SQLite](https://img.shields.io/badge/Database-SQLite-003B57?style=flat&logo=sqlite)

---

## 📋 Table of Contents

1. [Project Overview](#-project-overview)
2. [Features](#-features)
3. [Tech Stack](#-tech-stack)
4. [Project Architecture (MVC)](#-project-architecture-mvc)
5. [Data Structures Used](#-data-structures-used)
6. [Algorithms](#-algorithms)
7. [Database Schema](#-database-schema)
8. [API Reference](#-api-reference)
9. [How It Works — Module by Module](#-how-it-works--module-by-module)
10. [File Structure](#-file-structure)
11. [Setup & Running](#-setup--running)

---

## 🌐 Project Overview

**Smart Healthcare Dashboard** is a real-world hospital management system built using **Laravel 12 MVC** architecture. It simulates an intelligent healthcare dispatch system that:

- Finds the **shortest path** to the nearest hospital using **Dijkstra's Algorithm**
- Manages a **priority-sorted patient triage queue** using a **Min-Priority Queue**
- Fetches **live drug safety alerts** from the FDA API
- Discovers **real nearby hospitals** via OpenStreetMap's Overpass API using GPS
- Allows patients to **book specialist appointments** (persisted to database)
- Provides an **AI chat assistant** (MediBot) for symptom guidance

Everything follows strict **Laravel MVC** patterns: Models, Controllers, Form Requests, Blade Views, and RESTful API routes.

---

## ✨ Features

| Module | Description |
|---|---|
| 🏠 **Overview** | Real-time stats — doctors, beds, triage queue, latency |
| 🚑 **Emergency Routing** | Dijkstra shortest-path to all hospitals, live dispatch |
| 🏥 **Triage Queue** | Priority queue — severity 1 (critical) served first |
| 👨‍⚕️ **Doctor Booking** | Search specialists, book appointments (saved to DB) |
| ⚠️ **Drug Alerts** | Live FDA drug safety events with curated fallback |
| 🔒 **Health Vault** | Encrypted personal vitals & identity card |
| ⚙️ **Admin Panel** | Hospital bed management, triage operations, system health |
| 🤖 **MediBot AI** | Keyword-based symptom chat assistant |
| 🚨 **SOS** | One-click emergency dispatch with animated overlay |

---

## 🛠 Tech Stack

### Backend
| Layer | Technology |
|---|---|
| Framework | **Laravel 12** (PHP 8.2+) |
| Language | **PHP** |
| Database | **SQLite** (file-based, zero config) |
| ORM | **Eloquent** |
| HTTP Client | **Laravel HTTP (Guzzle)** — for FDA & OSM APIs |
| Mail | **Laravel Mail** — SOS alert emails |

### Frontend
| Layer | Technology |
|---|---|
| Templating | **Blade** (Laravel's MVC view engine) |
| Styling | **Vanilla CSS** with CSS variables |
| JS | **Vanilla ES Modules** (no React/Vue) |
| Build Tool | **Vite 7** with `laravel-vite-plugin` |
| Fonts | **Plus Jakarta Sans** (Google Fonts) |

### External APIs
| API | Purpose |
|---|---|
| **OpenStreetMap Overpass API** | Real nearby hospital discovery via GPS coordinates |
| **openFDA Drug Events API** | Live drug safety alerts (`/drug/event.json`) |

---

## 🏗 Project Architecture (MVC)

```
┌─────────────────────────────────────────────────────────┐
│                      BROWSER (Client)                   │
│  dashboard.blade.php → fetch() → /api/* endpoints       │
└──────────────────────────┬──────────────────────────────┘
                           │ HTTP Request
┌──────────────────────────▼──────────────────────────────┐
│                    ROUTES LAYER                         │
│   routes/web.php   (HTML pages)                         │
│   routes/api.php   (JSON endpoints)                     │
└──────────────────────────┬──────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────┐
│                  CONTROLLER LAYER                       │
│  DashboardController  → renders views                   │
│  HospitalController   → Hospital CRUD                   │
│  DoctorController     → Doctor CRUD                     │
│  AppointmentController→ Appointment CRUD                │
│  TriageController     → Triage queue operations         │
│  GraphController      → Returns routing graph           │
│  AlertController      → Fetches FDA alerts              │
│  NearbyHospitalController → OpenStreetMap integration   │
│  ContactController    → SOS email dispatch              │
└──────────────────────────┬──────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────┐
│                    MODEL LAYER                          │
│  Hospital        (hospitals table)                      │
│  Doctor          (doctors table)                        │
│  Appointment     (appointments table)                   │
│  TriagePatient   (triage_patients table)               │
│  User            (users table)                          │
└──────────────────────────┬──────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────┐
│                    DATABASE (SQLite)                    │
│   database/database.sqlite                              │
└─────────────────────────────────────────────────────────┘
```

---

## 🧩 Data Structures Used

This project uses **4 key data structures** — two in the backend (PHP) and two in the frontend (JavaScript).

---

### 1. 📊 Weighted Adjacency Graph (Backend + Frontend)

**File:** [`app/Http/Controllers/GraphController.php`](app/Http/Controllers/GraphController.php)
**File:** [`resources/js/algorithms/dijkstra.js`](resources/js/algorithms/dijkstra.js)

**What it is:**
A **weighted undirected graph** represented as a **PHP associative array** (equivalent to a HashMap/Dictionary). Each node is a hospital, and each edge weight is the travel time in minutes.

**How it's stored (PHP):**
```php
$graph = [
    'User' => [
        'LPU University Health Centre' => 3,   // 3 minutes away
        'City Central General'         => 5,   // 5 minutes away
        'St. Mary Specialized'         => 12,
        'Apollo Health Hub'            => 18,
    ],
    'City Central General' => [
        'User'                         => 5,
        'LPU University Health Centre' => 6,
        'St. Mary Specialized'         => 8,
        'Apollo Health Hub'            => 10,
    ],
    // ... more nodes
];
```

**Why this structure?**
- **O(1) average lookup** for neighbors of any node
- Naturally represents bidirectional roads (both directions stored)
- Easy to serialize to JSON for the frontend via `response()->json($graph)`
- Dijkstra's algorithm operates directly on this adjacency map

**Data Flow:**
```
PHP Graph Array → JSON API (/api/graph) → JS Object → Dijkstra() → Sorted distances
```

---

### 2. 🔢 Min-Priority Queue — Hospital Routing (Frontend)

**File:** [`resources/js/algorithms/dijkstra.js`](resources/js/algorithms/dijkstra.js)

**What it is:**
A **min-heap based priority queue** used internally by Dijkstra's algorithm to always process the unvisited node with the smallest known distance first.

**Implementation:**
```javascript
class MinPriorityQueue {
    constructor() { this.nodes = []; }

    enqueue(node, priority) {
        this.nodes.push({ node, priority });
        this._sort(); // maintain min-heap order
    }

    dequeue() { return this.nodes.shift(); } // O(1) extract minimum

    updatePriority(node, priority) {
        const idx = this.nodes.findIndex(n => n.node === node);
        if (idx !== -1) { this.nodes[idx].priority = priority; this._sort(); }
    }

    _sort() { this.nodes.sort((a, b) => a.priority - b.priority); }
}
```

**Why this structure?**
- Ensures Dijkstra always expands the **globally minimum distance** node next
- `dequeue()` is O(1) — always the first element (already sorted)
- `updatePriority()` enables **relaxation** of edge weights

---

### 3. 🏥 Patient Triage Priority Queue (Frontend + Backend)

**File:** [`resources/js/algorithms/priorityQueue.js`](resources/js/algorithms/priorityQueue.js)
**File:** [`app/Models/TriagePatient.php`](app/Models/TriagePatient.php)

**What it is:**
A **sorted array-based priority queue** for patient triage. Priority 1 = most critical (life-threatening), Priority 4 = least urgent (minor). The queue is **insertion-sorted** — when a new patient arrives, they are placed at the correct position.

**Frontend Implementation:**
```javascript
class PriorityQueue {
    constructor() { this.items = []; }

    enqueue(patient, priority) {
        const el = { patient, priority };
        let added = false;
        for (let i = 0; i < this.items.length; i++) {
            if (el.priority < this.items[i].priority) {
                this.items.splice(i, 0, el); // Insert before lower-priority patient
                added = true;
                break;
            }
        }
        if (!added) this.items.push(el); // Add to end if lowest priority
    }

    dequeue() { return this.items.shift(); } // Always serve the most critical first
    peek()    { return this.items[0]; }      // See next patient without removing
}
```

**Priority Scale:**
| Priority | Level | Response Time |
|---|---|---|
| 1 | 🔴 Life-Threatening | Immediate |
| 2 | 🟠 Urgent | 15 minutes |
| 3 | 🟡 Stable | 30 minutes |
| 4 | 🟢 Minor | Routine |

**Backend Persistence:**
The queue is also persisted to the SQLite database via the `TriagePatient` model. A custom **Eloquent scope** replicates the priority ordering in SQL:
```php
// app/Models/TriagePatient.php
public function scopeWaiting($query)
{
    return $query->where('status', 'waiting')->orderBy('severity');
}
```

---

### 4. 🗄️ Relational Database Tables (Backend — SQL via Eloquent)

**What it is:**
**Relational tables** linked by foreign keys, accessed via Eloquent ORM. This is the primary persistent data structure.

**Relationships:**
```
hospitals ──< doctors          (one hospital has many doctors)
doctors   ──< appointments     (one doctor has many appointments)
```

**Key Eloquent relationships:**
```php
// Hospital Model
public function doctors() {
    return $this->hasMany(Doctor::class);
}

// Doctor Model
public function hospital() {
    return $this->belongsTo(Hospital::class);
}

// Appointment Model
public function doctor() {
    return $this->belongsTo(Doctor::class);
}
```

---

## ⚙️ Algorithms

### Dijkstra's Shortest Path Algorithm

**File:** [`resources/js/algorithms/dijkstra.js`](resources/js/algorithms/dijkstra.js)

**Purpose:** Find the shortest travel time from "User" to all hospitals in the graph.

**How it works, step by step:**

```
Input Graph:
  User --3-- LPU Health Centre
  User --5-- City Central
  City Central --8-- St. Mary
  City Central --10-- Apollo

Step 1: Initialize
  distances = { User:0, LPU:∞, CityC:∞, StMary:∞, Apollo:∞ }
  MinQueue  = [(User, 0)]

Step 2: Process User (dist=0)
  → Relax LPU:   0+3  = 3  < ∞  → update to 3
  → Relax CityC: 0+5  = 5  < ∞  → update to 5
  MinQueue = [(LPU,3), (CityC,5)]

Step 3: Process LPU (dist=3) — nearest!
  → Relax CityC: 3+6 = 9 > 5  → no update
  MinQueue = [(CityC,5)]

Step 4: Process CityC (dist=5)
  → Relax StMary: 5+8  = 13 < ∞  → update to 13
  → Relax Apollo: 5+10 = 15 < ∞  → update to 15
  MinQueue = [(StMary,13), (Apollo,15)]

Final Result:
  User → LPU:     3  min  ← NEAREST
  User → CityC:   5  min
  User → StMary: 13  min
  User → Apollo: 15  min
```

**Time Complexity:** O((V + E) log V) where V = hospitals, E = road connections

---

### Haversine Formula (Distance Calculation)

**File:** [`app/Http/Controllers/NearbyHospitalController.php`](app/Http/Controllers/NearbyHospitalController.php)

**Purpose:** Calculate the real-world distance (in km) between the user's GPS coordinates and each OpenStreetMap hospital node.

```php
$earthRadius = 6371; // km
$latDiff = deg2rad($node['lat'] - $userLat);
$lonDiff = deg2rad($node['lon'] - $userLng);

$a = sin($latDiff/2)² + cos(lat1) × cos(lat2) × sin($lonDiff/2)²
$c = 2 × atan2(√a, √(1-a))
$distance = $earthRadius × $c;
```

Results are then **sorted ascending** by distance — closest hospitals appear first.

---

## 🗃️ Database Schema

```sql
┌─────────────────────────────────┐
│           hospitals             │
├──────────────────┬──────────────┤
│ id               │ INTEGER PK   │
│ name             │ VARCHAR      │
│ type             │ VARCHAR      │
│ location         │ VARCHAR      │
│ latitude         │ DECIMAL(10,7)│
│ longitude        │ DECIMAL(10,7)│
│ emergency_status │ BOOLEAN      │
│ beds             │ INTEGER      │
│ services         │ JSON         │
│ created_at       │ TIMESTAMP    │
│ updated_at       │ TIMESTAMP    │
└──────────────────┴──────────────┘
         │ 1
         │ hasMany
         │ *
┌─────────────────────────────────┐
│            doctors              │
├──────────────────┬──────────────┤
│ id               │ INTEGER PK   │
│ name             │ VARCHAR      │
│ specialization   │ VARCHAR      │
│ hospital_id      │ FK → hospitals│
│ availability     │ VARCHAR      │
│ rating           │ DECIMAL(2,1) │
│ created_at       │ TIMESTAMP    │
│ updated_at       │ TIMESTAMP    │
└──────────────────┴──────────────┘
         │ 1
         │ hasMany
         │ *
┌─────────────────────────────────┐
│          appointments           │
├──────────────────┬──────────────┤
│ id               │ INTEGER PK   │
│ doctor_id        │ FK → doctors │
│ doctor_name      │ VARCHAR      │
│ specialization   │ VARCHAR      │
│ appointment_date │ VARCHAR      │
│ status           │ VARCHAR      │  ← Confirmed / Cancelled
│ created_at       │ TIMESTAMP    │
│ updated_at       │ TIMESTAMP    │
└──────────────────┴──────────────┘

┌─────────────────────────────────┐
│         triage_patients         │
├──────────────────┬──────────────┤
│ id               │ INTEGER PK   │
│ patient_name     │ VARCHAR      │
│ condition        │ VARCHAR      │
│ severity         │ TINYINT(1-4) │  ← 1=Critical, 4=Minor
│ status           │ VARCHAR      │  ← waiting / admitted
│ created_at       │ TIMESTAMP    │
│ updated_at       │ TIMESTAMP    │
└─────────────────────────────────┘
```

---

## 📡 API Reference

All API routes return JSON. Base URL: `http://127.0.0.1:8000`

### Hospitals
| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/hospitals` | All hospitals |
| GET | `/api/hospitals/{id}` | Single hospital + doctors |
| GET | `/api/nearby?lat=&lng=` | Real hospitals near GPS coords (OSM) |
| GET | `/api/emergency` | Emergency-active hospitals by bed count |

### Doctors
| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/doctors` | All doctors with hospital name |
| GET | `/api/doctors/{id}` | Single doctor detail |

### Appointments
| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/appointments` | All appointments |
| POST | `/api/appointments` | Book a new appointment |
| DELETE | `/api/appointments/{id}` | Cancel appointment |

### Triage Queue
| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/triage` | All waiting patients (sorted by severity) |
| POST | `/api/triage` | Enroll new patient |
| POST | `/api/triage/process` | Admit highest-priority patient |
| DELETE | `/api/triage/{id}` | Remove specific patient |

### Utilities
| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/graph` | Hospital routing graph (for Dijkstra) |
| GET | `/api/alerts` | Live FDA drug safety alerts |
| POST | `/api/sos-alert` | Trigger SOS email dispatch |

---

## 🔄 How It Works — Module by Module

### 1. Emergency Routing (Dijkstra)

```
User opens Emergency tab
       ↓
JS calls GET /api/graph
       ↓
GraphController returns PHP adjacency array as JSON
       ↓
dashboard.js passes graph to findShortestPath('User')
       ↓
Dijkstra runs using MinPriorityQueue
       ↓
Returns { distances: { 'LPU': 3, 'City Central': 5, ... } }
       ↓
Results sorted ascending and rendered as route cards
       ↓
User clicks "Dispatch" → alert confirms routing
```

### 2. Patient Triage

```
Nurse fills in patient name + condition + severity (1-4)
       ↓
JS: PriorityQueue.enqueue(patient, severity)
       ↓
Queue re-sorts — P1 always at front
       ↓
POST /api/triage → TriageController@store
       ↓
TriagePatient saved to DB (status: 'waiting')
       ↓
Queue display re-renders with new order
       ↓
"Process Next" → dequeue() → POST /api/triage/process
       ↓
DB record updated to status: 'admitted'
```

### 3. Nearby Hospitals (GPS + OpenStreetMap)

```
Browser requests GPS via navigator.geolocation
       ↓
GET /api/nearby?lat={lat}&lng={lng}
       ↓
NearbyHospitalController builds Overpass API query:
  [out:json];node["amenity"="hospital"](around:10000,{lat},{lng});out;
       ↓
HTTP::get('https://overpass-api.de/api/interpreter')
       ↓
For each OSM node → Haversine formula → distance in km
       ↓
Sort by distance → take nearest 8
       ↓
If OSM fails → fallback to local DB hospitals
       ↓
Return JSON → renderHome() shows hospital grid
```

### 4. Doctor Booking

```
User searches in Specialist Directory (client-side filter)
       ↓
Clicks "Book" on a doctor card
       ↓
bookAppointment(id, name, spec) in dashboard.js
       ↓
POST /api/appointments → AppointmentController@store
       ↓
StoreAppointmentRequest validates fields
       ↓
Appointment::create() → saved to DB
       ↓
Toast notification appears → booking panel updates
       ↓
Admin panel "Confirmed Appointments" counter increments
```

### 5. Drug Safety Alerts (FDA API)

```
GET /api/alerts → AlertController@index
       ↓
Http::timeout(5)->get('https://api.fda.gov/drug/event.json?limit=5')
       ↓
If successful:
  Map FDA events → { title, description, severity, timestamp }
       ↓
If FDA unreachable:
  Return 5 curated fallback alerts (drug recalls, advisories)
       ↓
JS renderAlerts() → styled alert cards with severity color coding
```

### 6. SOS Dispatch

```
User clicks "INITIATE SOS"
       ↓
triggerSOS() shows full-screen red overlay
       ↓
POST /api/sos-alert → ContactController@sosAlert
       ↓
SOSAlertMail sent to configured admin email
       ↓
After 2s → overlay shows "Unit Dispatched" with ETA card
       ↓
User can click "Cancel SOS" to dismiss
```

---

## 📁 File Structure

```
hospital/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php     ← Web: renders dashboard view
│   │   │   ├── HospitalController.php      ← API: hospitals CRUD
│   │   │   ├── DoctorController.php        ← API: doctors CRUD
│   │   │   ├── AppointmentController.php   ← API: bookings CRUD
│   │   │   ├── TriageController.php        ← API: triage queue ops
│   │   │   ├── GraphController.php         ← API: routing graph
│   │   │   ├── AlertController.php         ← API: FDA drug alerts
│   │   │   ├── NearbyHospitalController.php← API: OSM nearby search
│   │   │   └── ContactController.php       ← Web+API: SOS/contact mail
│   │   └── Requests/
│   │       ├── StoreAppointmentRequest.php ← Validates appointment input
│   │       └── StoreTriageRequest.php      ← Validates triage enrollment
│   └── Models/
│       ├── Hospital.php        ← hasMany doctors
│       ├── Doctor.php          ← belongsTo hospital, hasMany appointments
│       ├── Appointment.php     ← belongsTo doctor
│       ├── TriagePatient.php   ← scopeWaiting() ordered by severity
│       └── User.php
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_hospitals_table.php
│   │   ├── ..._create_doctors_table.php
│   │   ├── ..._create_appointments_table.php
│   │   └── ..._create_triage_patients_table.php
│   ├── seeders/
│   │   ├── HospitalSeeder.php  ← Seeds 4 hospitals + 4 doctors
│   │   └── DatabaseSeeder.php
│   └── database.sqlite         ← SQLite database file
│
├── resources/
│   ├── css/
│   │   └── app.css             ← All dashboard styles (CSS variables, components)
│   ├── js/
│   │   ├── app.js              ← Entry point — imports dashboard.js
│   │   ├── dashboard.js        ← All dashboard logic (init, render, fetch)
│   │   └── algorithms/
│   │       ├── dijkstra.js     ← Dijkstra + MinPriorityQueue (ES module)
│   │       └── priorityQueue.js← Patient triage PriorityQueue (ES module)
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php   ← Master layout (head, nav, footer)
│       ├── partials/
│       │   ├── nav.blade.php           ← Top navigation bar
│       │   ├── sos_overlay.blade.php   ← SOS emergency overlay
│       │   └── chat_widget.blade.php   ← MediBot chat widget
│       ├── dashboard.blade.php ← Main dashboard (extends layout)
│       └── welcome.blade.php   ← Landing page
│
└── routes/
    ├── web.php     ← HTML routes (dashboard, home, contact)
    └── api.php     ← JSON API routes (17 RESTful endpoints)
```

---

## 🚀 Setup & Running

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+ & npm

### Installation

```bash
# 1. Clone and install PHP dependencies
git clone <repo-url>
cd hospital
composer install

# 2. Install JS dependencies
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Run migrations and seed the database
php artisan migrate --seed

# 5. Start both servers (in two terminals)
php artisan serve          # Terminal 1 → http://127.0.0.1:8000
npm run dev                # Terminal 2 → Vite HMR on :5173
```

### Access
| URL | Description |
|---|---|
| `http://127.0.0.1:8000` | Landing page |
| `http://127.0.0.1:8000/dashboard` | Main dashboard |
| `http://127.0.0.1:8000/api/hospitals` | Hospital JSON API |

---

## 👨‍💻 Author

Built by **Narendra** — LPU CSE Student
Patient ID in system: `#SHC-2026-001`

---

> **Academic Note:** This project demonstrates practical application of **Graph Theory (Dijkstra's Algorithm)**, **Priority Queue ADT**, **MVC Architecture**, **RESTful API Design**, and **Real-time External API Integration** in a full-stack Laravel application.
