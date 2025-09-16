# **BARANGAY MANAGEMENT INFORMATION SYSTEM — INHABITANT PROFILING MODULE**

*(For the City of Manila — Laravel-Based Web Application)*

---

## **🏙️ PROJECT OVERVIEW**

You are tasked with developing a secure, scalable, and user-friendly Laravel web application for the Barangay Management Information System (BMIS) serving the City of Manila. The Inhabitant Profiling Module is the foundational module, designed to digitize, manage, and report on demographic, household, deceased, and barangay official data — enabling data-driven governance, efficient public service delivery, and compliance with Philippine laws (e.g., Data Privacy Act of 2012).

This system will be used daily by barangay staff, captains, and authorized personnel. It must be intuitive, mobile-responsive, bilingual-capable (English/Tagalog), and future-ready for GIS, API, and mobile app integrations.

---

## **🧩 MODULE COMPONENTS & FEATURES**

---

### **1\. 🧑 INHABITANT PROFILE MANAGEMENT**

#### **📄 FIELDS TO CAPTURE**

Personal & Physical Details

* Full Name (First, Middle, Last, Suffix)  
* Date of Birth → Auto-calculated Age  
* Gender  
* Blood Type (A+, A-, B+, B-, AB+, AB-, O+, O-)  
* Height (in meters, e.g., 1.75)  
* Weight (in kilograms, e.g., 68\)  
* Complexion (Fair, Medium, Dark, Very Dark — dropdown)  
* Civil Status (Single, Married, Widowed, Separated, etc.)  
* Citizenship  
* Religion  
* Ethnicity (Tagalog, Cebuano, Ilocano, Chinese-Filipino, Other — free text or dropdown)  
* Educational Attainment  
* Occupation

Civic & Voter Information

* Registered Voter (Yes/No)  
* Resident Voter (Yes/No — registered in this barangay)  
* Last Voted Year (e.g., 2022 — optional, only if Registered Voter \= Yes)

Identification & Social Services

* ID Type & Number (PhilSys, Voter’s ID, SSS, TIN, UMID, Passport, etc.)  
* 4Ps Beneficiary (Yes/No)  
* Senior Citizen (auto-flag if age ≥ 60\)  
* PWD (Person with Disability — Yes/No \+ Type dropdown)  
* Indigenous Person (Yes/No \+ Tribe)

Contact & Location

* Mobile Number, Email, Landline  
* Full Address (House No., Street, Purok/Zone, Barangay)  
* Photo Upload (optional, with preview & cropping)

System & Status

* Date Registered in Barangay  
* Status (Active, Deceased, Moved Out, Archived)  
* Created By / Updated By (Staff reference)  
* QR Code ID (auto-generated for verification)

#### **✨ FEATURES**

* CRUD Operations with server \+ client-side validation  
* Advanced Search & Filters (by zone, age, voter status, 4Ps, ethnicity, etc.)  
* Bulk Import via CSV/Excel (with row-by-row error logging)  
* QR Code generation (downloadable/printable)  
* Soft Delete \+ Restore Functionality  
* Activity Log (who created/updated/deleted \+ timestamp)  
* Auto-flag Senior Citizen / Voter Eligibility  
* Photo optimization (resize, compress on upload)

---

### **2\. 🏠 HOUSEHOLD PROFILE MANAGEMENT (WITH MAP COORDINATES)**

#### **📄 FIELDS TO CAPTURE**

Core Household Info

* Household ID (auto-generated, e.g., HH-MNL-00123)  
* Head of Household (linked to Inhabitant Profile)  
* Full Address (House No., Street, Purok/Zone, Barangay)  
* Total Members (auto-count from linked inhabitants)  
* Zone/Purok (for spatial grouping)

Household Classification

* Household Type (Nuclear, Single Parent, Extended, Childless, Grandparent-led, Stepfamily, Other)  
* Household Unit Type (Single-family House, Townhouse, Condominium, Duplex, Mobile Home, Informal Dwelling, Other)

Socioeconomic & Utilities

* Income Bracket (Low: \<₱10k, Medium: ₱10k–₱50k, High: \>₱50k)  
* Housing Tenure (Owned, Rented, Rent-free, Informal Settler)  
* Water Source (Faucet, Deep Well, Public Standpipe, etc.)  
* Sanitation Type (Water-sealed, Pit, Open Pit, None)  
* Electricity Source (Grid, Solar, Generator, None)

📍 GEOGRAPHIC COORDINATES (NEW)

* Latitude (decimal, e.g., 14.599512)  
* Longitude (decimal, e.g., 120.984222)  
* Location Accuracy (Manual, GPS Device, Google Maps Pin, Geocoded, Approximate)  
* Map Notes (e.g., “Behind sari-sari store”, “Second floor, blue gate”)

System Info

* Date Registered  
* Created By / Updated By

#### **✨ FEATURES**

* Link multiple inhabitants to household (via pivot table with relationship: e.g., “Spouse”, “Child”)  
* Auto-update member count & validate Head of Household  
* Household Tree View (visualize relationships)  
* Search by zone, type, income, size, or coordinates  
* Printable Household Summary Card (PDF)  
* 🗺️ Interactive Map Dashboard (Leaflet.js or Google Maps):  
  * Pin households on map  
  * Filter by type, zone, status, etc.  
  * Click pin → view summary \+ link to profile  
  * Cluster view for dense areas  
  * “Use My Location” for mobile capture  
  * Geocode from address (optional API)  
  * Export as KML/GeoJSON for GIS  
* Coordinate validation (within Manila bounds: \~14.3°–14.8°N, 120.8°–121.1°E)

---

### **3\. ☠️ DECEASED RECORDS**

#### **📄 FIELDS TO CAPTURE**

* Linked Inhabitant Record (auto-fetches name, age, address)  
* Date of Death  
* Cause of Death (Natural, Accident, Illness, Homicide, Suicide, Undetermined — dropdown \+ optional notes)  
* Place of Death (Home, Hospital, Elsewhere)  
* Burial Details (Cemetery Name, Burial Date, Permit Number)  
* Reported By (Staff Name \+ Timestamp)

#### **✨ FEATURES**

* Auto-update inhabitant status to “Deceased”  
* Archive mode (hidden from active lists, visible in reports)  
* Generate Death Certificate (official barangay PDF template)  
* Filter deceased by year, cause, zone  
* Activity log for audit trail

---

### **4\. 👔 BARANGAY OFFICIALS REGISTRY**

#### **📄 FIELDS TO CAPTURE**

* Full Name (linked to Inhabitant Profile)  
* Position (Barangay Captain, Kagawad, SK Chairperson, Treasurer, Secretary, BHW, Tanod, etc.)  
* Term Start Date & Term End Date  
* Contact Details (Mobile, Email)  
* Signature Upload (PNG/JPG — for documents)  
* Status (Incumbent, Former)  
* Appointed or Elected (dropdown)

#### **✨ FEATURES**

* Term validation (prevent overlapping terms)  
* Dashboard of current officials (with photo, contact, term countdown)  
* Historical log of past officials (filter by year/position)  
* Generate printable Official Directory (PDF/Excel)  
* Notify staff when term is about to expire (optional email/SMS)

---

### **5\. 📊 CONSOLIDATED REPORTS & DASHBOARDS**

#### **📈 REPORT TYPES**

* Population Summary (by Age Group, Gender, Zone, Ethnicity, Religion)  
* Household Distribution (by Type, Unit, Income, Zone)  
* Senior Citizens & PWDs Registry  
* 4Ps Beneficiaries List  
* Voter Participation Report (Registered, Resident, Last Voted Year)  
* Deceased Persons Summary (Annual/Monthly)  
* Barangay Officials Roster (Current & Former)  
* Custom Filtered Reports (e.g., “All single-parent households in Zone 3 with income \<₱10k”)

#### **✨ FEATURES**

* Real-time dashboard with charts (Chart.js or ApexCharts)  
* Export to PDF, Excel, CSV  
* Scheduled report generation (email or auto-download)  
* Print-optimized layouts  
* Role-based access (e.g., only Captain can export full voter lists)  
* Drag-and-drop or form-based filter builder  
* Map-based spatial reports (e.g., “Show all 4Ps households on map”)

---

## **🔐 ACCESS CONTROL & SECURITY**

### **👥 USER ROLES**

* Super Admin — Full system access, manage users/roles  
* Barangay Captain — View all, approve edits, export sensitive reports  
* Staff — Add/edit profiles, generate standard reports, pin locations  
* Viewer — Read-only access (e.g., auditors, visitors)

### **🔒 SECURITY & COMPLIANCE**

* Mask sensitive fields (ID numbers, coordinates, contact info) for non-authorized roles  
* Audit Trail: Log all create/update/delete actions with user \+ timestamp  
* Data Retention Policy (configurable archive/delete rules)  
* Consent Logging (optional — for RA 10173 compliance)  
* HTTPS, CSRF, SQL Injection Protection  
* Session timeout & login attempts lockout

---

## **🛠️ TECHNICAL STACK**

* Framework: Laravel 10+ (PHP 8.1+)  
* Database: MySQL 8.0+ (with spatial indexing for coordinates)  
* Frontend: Blade \+ Tailwind CSS (or Bootstrap 5\) — Livewire optional for reactivity  
* Mapping: Leaflet.js (recommended) or Google Maps JavaScript API  
* Packages:  
  * `spatie/laravel-permission` — roles & permissions  
  * `maatwebsite/excel` — import/export  
  * `barryvdh/laravel-dompdf` — PDF reports  
  * `intervention/image` — image handling  
  * `spatie/laravel-activitylog` — audit trail  
  * `laravel/ui` or `livewire/livewire`  
* Queue: Redis or Database for report/map exports  
* Testing: PHPUnit / Pest (recommended)

---

## 

## 

## 

## **📁 DATA MODEL SNAPSHOT**

Php

// Inhabitant

id, first\_name, middle\_name, last\_name, suffix, birth\_date, gender, blood\_type, height, weight, complexion,

civil\_status, citizenship, religion, ethnicity, education, occupation,

registered\_voter, resident\_voter, last\_voted\_year,

id\_type, id\_number, is\_4ps, is\_senior, is\_pwd, pwd\_type, is\_ip, ip\_tribe,

mobile, email, address, zone, photo\_path, status, registered\_at, created\_by, updated\_by

// Household

id, household\_id, head\_id, address, zone, household\_type, household\_unit,

income\_bracket, housing\_tenure, water\_source, sanitation\_type, electricity\_source,

latitude, longitude, location\_accuracy, map\_notes,

member\_count, registered\_at, created\_by, updated\_by

// HouseholdMember (Pivot)

household\_id, inhabitant\_id, relationship\_to\_head

// Deceased

inhabitant\_id, date\_of\_death, cause\_of\_death, place\_of\_death, burial\_details, reported\_by, reported\_at

// Official

inhabitant\_id, position, term\_start, term\_end, contact, signature\_path, status, appointed\_or\_elected

// ReportLog

user\_id, report\_name, filters\_json, generated\_at, file\_path, format

---

## **📈 DELIVERABLES**

1. ✅ Fully functional Laravel module (UI \+ Backend \+ Database)  
2. ✅ Database migrations, seeders, and factories (with Manila sample data \+ coordinates)  
3. ✅ Role-based dashboards and permission controls  
4. ✅ Interactive Map Dashboard with filterable household pins  
5. ✅ Report engine with exports (PDF/Excel/CSV/KML)  
6. ✅ Bulk import/export tools with validation  
7. ✅ Audit logs and activity tracking  
8. 📄 Documentation: Installation Guide, User Manual, Data Dictionary  
9. 🧪 (Optional) Feature & Unit Tests

---

## **🌐 UI/UX REQUIREMENTS**

* Clean, professional, government-appropriate interface  
* Fully responsive (mobile, tablet, desktop)  
* Accessibility compliant (WCAG 2.1 AA)  
* Loading states, success/error toasts, form validation  
* Breadcrumb navigation and intuitive menus  
* Printable & export-friendly report layouts  
* Map interface with zoom, pan, cluster, and legend controls

---

## **📅 RECOMMENDED DEVELOPMENT PHASES**

|  |  |  |
| ----- | ----- | ----- |
| 1 | Inhabitant \+ Household CRUD | Profiles, search, linking, photo upload |
| 2 | Map Integration \+ Coordinates | Leaflet map, pinning, geocoding, mobile GPS |
| 3 | Deceased \+ Officials Registry | Status workflows, term management, certs |
| 4 | Reporting Engine \+ Dashboard | Charts, filters, exports, map overlays |
| 5 | Permissions \+ Audit \+ Data Privacy | Role masking, logs, compliance features |

