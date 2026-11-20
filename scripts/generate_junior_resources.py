import os
import csv
import random

os.makedirs("public/resources/junior", exist_ok=True)
base = "public/resources/junior"

# 1. environmental_observation_template.csv
with open(os.path.join(base, "environmental_observation_template.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Observation_ID", "Date", "Time", "Location_Municipality", "Site_Type", "Primary_Pollutant_Observed", "Source_Type", "Severity_Rating_1_5", "Evidence_Notes", "Photo_Filename"])
    writer.writerow(["ENV-OBS-001", "2026-11-01", "08:30", "Lalitpur Ward 4", "Riverbank Verge", "Single-use Polyethylene Bags", "Non-point Runoff", "4", "Accumulation at bridge pilings blocking storm drainage", "photo_env_001.jpg"])
    writer.writerow(["ENV-OBS-002", "2026-11-01", "09:15", "Kathmandu Ward 10", "Bus Corridor", "Diesel Particulate Soot", "Point Emission", "5", "High tailpipe opacity from aged microbuses during morning rush", "photo_env_002.jpg"])
    writer.writerow(["ENV-OBS-003", "2026-11-02", "16:00", "Bhaktapur Ward 2", "Public Park Verge", "PET Plastic Beverage Bottles", "Littering", "3", "Discarded water bottles near open seating pavilion", "photo_env_003.jpg"])

# 2. sample_litter_audit_dataset.csv
with open(os.path.join(base, "sample_litter_audit_dataset.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Transect_ID", "Zone_Name", "Material_Category", "Sub_Type", "Count_Units", "Weight_Estimate_grams", "Recyclability_Status", "Dominant_Brand_Identified"])
    items = [
        ("T-01", "Bagmati Corridor A", "Soft Plastic", "Snack Packaging / Wrapper", 142, 426, "Non-recyclable", "WaiWai / Lays"),
        ("T-01", "Bagmati Corridor A", "Rigid Plastic", "PET Water Bottle (500ml)", 68, 1020, "Recyclable", "Aquafina / Kinley"),
        ("T-01", "Bagmati Corridor A", "Paper & Cardboard", "Paper Tea Cups (PE lined)", 94, 376, "Non-recyclable", "Generic local stall"),
        ("T-01", "Bagmati Corridor A", "Metal", "Beverage Cans (Aluminum)", 18, 270, "Recyclable", "Red Bull / Coke"),
        ("T-01", "Bagmati Corridor A", "Glass", "Broken Beverage Bottles", 12, 1800, "Recyclable", "Beer / Liquor"),
        ("T-02", "Patan Commercial Square", "Soft Plastic", "Single-use Shopping Bags", 115, 575, "Non-recyclable", "Black grocery bags"),
        ("T-02", "Patan Commercial Square", "Rigid Plastic", "Takeaway Food Containers", 44, 660, "Recyclable", "Generic catering"),
        ("T-02", "Patan Commercial Square", "Organic Waste", "Food Scraps & Fruit Peels", 85, 3400, "Compostable", "Market stalls"),
        ("T-03", "Residential Green Belt", "Soft Plastic", "Milk Pouches (LDPE)", 53, 212, "Recyclable", "DDC / Sita Milk"),
        ("T-03", "Residential Green Belt", "Rigid Plastic", "Bottle Caps (HDPE)", 77, 154, "Recyclable", "Various"),
    ]
    for row in items:
        writer.writerow(row)

# 3. sample_kathmandu_valley_biodiversity_dataset.csv
with open(os.path.join(base, "sample_kathmandu_valley_biodiversity_dataset.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Record_ID", "Common_Name", "Scientific_Name", "Taxonomic_Group", "Conservation_Status_IUCN", "Habitat_Type", "Canopy_Layer", "Observed_Abundance", "Ecological_Role"])
    records = [
        ("BIO-001", "Peepal Tree", "Ficus religiosa", "Plantae / Moraceae", "Least Concern", "Sacred grove / Urban roadside", "Emergent Canopy", 24, "Keystone food source for frugivorous birds"),
        ("BIO-002", "Uttis", "Alnus nepalensis", "Plantae / Betulaceae", "Least Concern", "Subtropical moist slope", "Overstory Canopy", 85, "Nitrogen-fixing pioneer tree in degraded lands"),
        ("BIO-003", "Himalayan Bulbul", "Pycnonotus leucogenys", "Aves / Pycnonotidae", "Least Concern", "Urban garden & woodland", "Mid-canopy", 46, "Seed dispersal agent for fruiting shrubs"),
        ("BIO-004", "Spiny Babbler", "Turdoides nipalensis", "Aves / Leiothrichidae", "Least Concern (Endemic)", "Dense shrubbery & ravines", "Understory", 4, "Nepal endemic insectivore"),
        ("BIO-005", "Asian Honeybee", "Apis cerana", "Insecta / Apidae", "Data Deficient", "Agricultural fringe", "Herbaceous layer", 132, "Primary native pollinator for mustard and fruits"),
        ("BIO-006", "Mile-a-Minute Weed", "Mikania micrantha", "Plantae / Asteraceae", "Invasive Alien", "Riparian riverbank", "Smothering canopy", 310, "Invasive vine suppressing native sapling growth"),
        ("BIO-007", "Common Myna", "Acridotheres tristis", "Aves / Sturnidae", "Least Concern", "Urban open verge", "Ground & Rooftop", 68, "Opportunistic urban scavenger"),
        ("BIO-008", "Dubo Grass", "Cynodon dactylon", "Plantae / Poaceae", "Least Concern", "Lawn & park soil", "Ground cover", 450, "Soil erosion prevention on footpaths"),
    ]
    for row in records:
        writer.writerow(row)

# 4. biodiversity_observation_checklist.csv
with open(os.path.join(base, "biodiversity_observation_checklist.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Checklist_No", "Morphotype_Code", "Organism_Type", "Growth_Form_or_Behavior", "Specimen_Height_or_Size", "Reproductive_Structure_Present", "Sun_Exposure", "Field_Notes"])
    writer.writerow(["CHK-01", "PLANT-A", "Dicot Angiosperm", "Broadleaf Shrub", "1.2 m", "Yellow flowers (5 petals)", "Full Sun", "Opposite leaf arrangement; visited by small hoverflies"])
    writer.writerow(["CHK-02", "PLANT-B", "Monocot Angiosperm", "Tufted Perennial Grass", "0.3 m", "Spikelet inflorescence", "Partial Shade", "Dense fibrous root mat along footpath verge"])
    writer.writerow(["CHK-03", "FAUNA-A", "Invertebrate / Insect", "Lepidopteran (Butterfly)", "55 mm wingspan", "N/A", "Full Sun", "Foraging on marigold nectar; fast fluttering flight"])

# 5. stationery_sales_raw.csv
random.seed(42)
with open(os.path.join(base, "stationery_sales_raw.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Transaction_ID", "Date", "Customer_School", "Item_Category", "Item_Description", "Unit_Cost_NPR", "Quantity_Sold", "Discount_Rate"])
    categories = [
        ("Textbooks", "Class 11 Physics Laboratory Manual", 350, 0.10),
        ("Textbooks", "Class 12 Chemistry Guidebook", 420, 0.05),
        ("Lab Supplies", "Dissection Needle & Forceps Kit", 280, 0.15),
        ("Lab Supplies", "Glass Beaker 250ml Heat-Resistant", 190, 0.08),
        ("Writing Essentials", "A4 Spiral Graph Notebook 200p", 160, 0.12),
        ("Writing Essentials", "Scientific Drafting Ruler & Compass Set", 220, 0.10),
        ("Art Materials", "Poster Colour 12-Shade Box", 310, 0.05),
        ("Paper Goods", "White Chart Paper Pack of 25", 250, 0.15),
    ]
    schools = ["Prabhat Secondary School", "Kanti Higher Secondary", "Everest Model College", "Himalayan Science Academy", "Bagmati Boarding School"]
    for i in range(1, 61):
        cat, desc, cost, disc = random.choice(categories)
        qty = random.randint(5, 50)
        sch = random.choice(schools)
        writer.writerow([f"TXN-{1000+i}", f"2026-10-{random.randint(1,28):02d}", sch, cat, desc, cost, qty, disc])

# 6. student_marks_cohort.csv
with open(os.path.join(base, "student_marks_cohort.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Roll_No", "Student_Name", "Section", "Physics_Score", "Chemistry_Score", "Biology_Score", "Mathematics_Score"])
    for i in range(1, 121):
        # Generate realistic scores with positive/negative skews
        phy = min(98, max(28, int(random.gauss(65, 14))))
        chem = min(95, max(32, int(random.gauss(68, 12))))
        bio = min(99, max(25, int(random.gauss(62, 16))))
        math = min(100, max(20, int(random.gauss(70, 15))))
        # introduce 2 distinct top outliers
        if i == 15:
            phy, chem, bio, math = 98, 97, 96, 100
        elif i == 88:
            phy, chem, bio, math = 99, 98, 99, 99
        writer.writerow([f"STD-{i:03d}", f"Student_{i:03d}", random.choice(["A", "B", "C"]), phy, chem, bio, math])

# 7. battery_discharge_trials.csv
with open(os.path.join(base, "battery_discharge_trials.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Trial_ID", "Model_Alpha_Discharge_Hours", "Model_Beta_Discharge_Hours"])
    for i in range(1, 51):
        # Alpha is tightly clustered around 12.0 (stdev ~ 0.4)
        alpha = round(random.gauss(12.0, 0.4), 2)
        # Beta has high variance around 12.0 (stdev ~ 2.8)
        beta = round(random.gauss(12.0, 2.7), 2)
        writer.writerow([f"TR-{i:02d}", alpha, beta])

# 8. commuter_survey_raw.csv
with open(os.path.join(base, "commuter_survey_raw.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Respondent_ID", "Name", "City", "Transport_Mode", "Commute_Minutes", "Daily_Cost_NPR", "Satisfaction_Rating_1_5"])
    modes = ["Bus", "Microbus", "Motorbike", "Bicycle", "Walking"]
    cities_messy = ["Kathmandu", "kathmandu ", "KTM", "Pokhara", "pokhara", " Lalitpur", "Lalitpur", "Bhaktapur"]
    for i in range(1, 201):
        name = f"Commuter_{i}"
        city = random.choice(cities_messy)
        mode = random.choice(modes)
        mins = random.randint(15, 75)
        cost = random.randint(25, 200)
        rating = random.randint(1, 5)
        # introduce dirty data intentional for Task 4
        if i == 12:
            mins = -20
        elif i == 45:
            rating = 99
        elif i == 80:
            name, city, mode, mins, cost, rating = "Commuter_80", "Kathmandu", "Bus", 40, 50, 3
        elif i == 81: # duplicate
            name, city, mode, mins, cost, rating = "Commuter_80", "Kathmandu", "Bus", 40, 50, 3
        writer.writerow([f"RES-{i:03d}", name, city, mode, mins, cost, rating])

# 9. retail_sales_500.csv
with open(os.path.join(base, "retail_sales_500.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Sale_ID", "Date", "City", "Product_Category", "Payment_Method", "Transaction_Amount_NPR"])
    cities = ["Kathmandu", "Pokhara", "Biratnagar", "Butwal", "Nepalgunj"]
    cats = ["Groceries", "Electronics", "Apparel", "Health & Hygiene"]
    payments = ["Digital Wallet / Fonepay", "Cash", "Debit Card"]
    for i in range(1, 501):
        c = random.choice(cities)
        cat = random.choice(cats)
        if cat == "Electronics":
            amt = random.randint(1500, 8500)
        elif cat == "Apparel":
            amt = random.randint(800, 3500)
        elif cat == "Groceries":
            amt = random.randint(300, 2200)
        else:
            amt = random.randint(150, 1200)
        writer.writerow([f"SL-{i:04d}", f"2026-10-{random.randint(1,30):02d}", c, cat, random.choice(payments), amt])

# 10. student_demographics_performance.csv
with open(os.path.join(base, "student_demographics_performance.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Student_ID", "District", "School_Type", "Gender", "Weekly_Study_Hours", "Attendance_Rate_Percent", "Math_Score", "Physics_Score", "Chemistry_Score", "Biology_Score"])
    districts = ["Kathmandu", "Kaski", "Morang", "Rupandehi", "Chitwan"]
    types = ["Government Community", "Private Institutional"]
    for i in range(1, 151):
        hrs = random.randint(4, 25)
        att = min(100, max(60, int(random.gauss(88, 8))))
        math = min(100, max(30, int(hrs * 2.8 + random.gauss(35, 8))))
        phy = min(98, max(28, int(hrs * 2.6 + random.gauss(34, 9))))
        chem = min(97, max(30, int(hrs * 2.5 + random.gauss(36, 7))))
        bio = min(99, max(25, int(hrs * 2.7 + random.gauss(33, 8))))
        writer.writerow([f"STU-{i:03d}", random.choice(districts), random.choice(types), random.choice(["F", "M"]), hrs, att, math, phy, chem, bio])

# 11. study_hours_vs_grades.csv
with open(os.path.join(base, "study_hours_vs_grades.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Student_ID", "Weekly_Self_Study_Hours", "Final_Exam_Percentage"])
    for i in range(1, 61):
        hrs = round(random.uniform(4.0, 22.0), 1)
        # linear relation y = 3.25 * hrs + 38.5 + noise
        score = min(99.0, max(35.0, round(3.25 * hrs + 38.5 + random.gauss(0, 4.2), 1)))
        writer.writerow([f"STD-G12-{i:02d}", hrs, score])

# 12. flight_weather_log_365.csv
with open(os.path.join(base, "flight_weather_log_365.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Day_ID", "Month", "Weather_Condition", "Visibility_Meters", "Flight_Status"])
    for day in range(1, 366):
        # 80 days of fog / heavy storm
        if day in range(1, 50) or day in range(320, 351):
            cond = "Heavy Fog / Storm"
            vis = random.randint(400, 1800)
            # 75% delay when fog
            status = "Delayed (>1 hr)" if random.random() < 0.75 else "On-Time Arrival"
        else:
            cond = "Clear Weather"
            vis = random.randint(5000, 10000)
            # 14% delay when clear
            status = "Delayed (>1 hr)" if random.random() < 0.14 else "On-Time Arrival"
        writer.writerow([f"DAY-{day:03d}", f"M{(day//31)+1:02d}", cond, vis, status])

# 13. shiksha_nepal_program_data.csv
with open(os.path.join(base, "shiksha_nepal_program_data.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["School_Code", "Province", "District", "STEM_Kits_Delivered", "Students_Benefited", "Pre_Test_Average", "Post_Test_Average", "Expenditure_NPR"])
    provinces = ["Koshi", "Madhesh", "Bagmati", "Gandaki", "Lumbini", "Karnali", "Sudurpashchim"]
    for i in range(1, 101):
        prov = random.choice(provinces)
        kits = random.randint(10, 50)
        stds = kits * random.randint(15, 25)
        pre = round(random.uniform(42.0, 56.0), 1)
        post = round(pre + random.uniform(12.0, 24.0), 1)
        cost = kits * random.randint(3500, 4200) + random.randint(15000, 30000)
        writer.writerow([f"SCH-{i:03d}", prov, f"District_{i}", kits, stds, pre, post, cost])

# 14. national_skills_training_master.csv
with open(os.path.join(base, "national_skills_training_master.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Graduate_ID", "Discipline", "Province", "Course_Duration_Weeks", "Certification_Exam_Score", "Employed_Within_90_Days", "Starting_Salary_NPR"])
    disciplines = ["IT & Web Development", "Renewable Solar Technician", "Electrical & Wiring", "Hospitality & Culinary", "Agricultural Agronomy"]
    for i in range(1, 251):
        disc = random.choice(disciplines)
        prov = random.choice(["Koshi", "Bagmati", "Gandaki", "Lumbini"])
        weeks = 12 if "IT" in disc else (8 if "Hospitality" in disc else 16)
        score = random.randint(60, 98)
        emp = "Yes" if random.random() < 0.82 else "No"
        if disc == "IT & Web Development":
            salary = int(random.gauss(38500, 4200)) if emp == "Yes" else 0
        elif disc == "Renewable Solar Technician":
            salary = int(random.gauss(29000, 3500)) if emp == "Yes" else 0
        elif disc == "Hospitality & Culinary":
            salary = int(random.gauss(18200, 6800)) if emp == "Yes" else 0
        else:
            salary = int(random.gauss(24000, 3000)) if emp == "Yes" else 0
        writer.writerow([f"GRAD-{i:04d}", disc, prov, weeks, score, emp, salary])

# 15. potometer_transpiration_data.csv
with open(os.path.join(base, "potometer_transpiration_data.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Replicate_ID", "Treatment_Condition", "Chamber_Temp_C", "Relative_Humidity_Pct", "Wind_Speed_ms", "Leaf_Surface_Area_m2", "Water_Loss_60min_mL"])
    conditions = [
        ("Baseline Control", 22, 60, 0.2, 0.08, 14.2),
        ("High Temperature", 35, 60, 0.2, 0.08, 22.4),
        ("High Humidity", 22, 95, 0.2, 0.08, 3.1),
        ("Elevated Wind Velocity", 22, 60, 4.5, 0.08, 26.8),
    ]
    for name, temp, hum, wind, base_area, base_rate in conditions:
        for rep in range(1, 6):
            area = round(base_area + random.uniform(-0.01, 0.01), 3)
            # rate = base_rate * area + noise
            loss = round(base_rate * (area / 0.08) + random.gauss(0, 0.6), 2)
            writer.writerow([f"REP-{name[:3].upper()}-{rep}", name, temp, hum, wind, area, loss])

# 16. forest_biodiversity_survey.csv
with open(os.path.join(base, "forest_biodiversity_survey.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Plot_ID", "Site_Designation", "Species_Common_Name", "Scientific_Name", "Count_n_i"])
    # Site Alpha: Pristine native Oak-Rhododendron forest (high evenness)
    alpha_species = [
        ("Quercus semecarpifolia (Brown Oak)", 42),
        ("Rhododendron arboreum (Lali Gurans)", 38),
        ("Lyonia ovalifolia (Angeri)", 30),
        ("Castanopsis indica (Katus)", 28),
        ("Alnus nepalensis (Uttis)", 24),
        ("Symplocos pyrifolia (Kholme)", 18),
        ("Lindera pulcherrima (Phaame)", 12),
        ("Myrsine capitellata (Seto Kath)", 8),
    ]
    for sp, cnt in alpha_species:
        writer.writerow(["PLOT-A1", "Site Alpha (Pristine Broadleaf)", sp.split(" (")[0], sp, cnt])

    # Site Beta: Disturbed secondary pine stand (dominated by Pinus roxburghii)
    beta_species = [
        ("Pinus roxburghii (Chir Pine)", 156),
        ("Schima wallichii (Chilaune)", 16),
        ("Alnus nepalensis (Uttis)", 12),
        ("Rhododendron arboreum (Lali Gurans)", 6),
        ("Myrica esculenta (Kaphal)", 4),
        ("Rubus ellipticus (Ainselu)", 3),
        ("Woodfordia fruticosa (Dhaiyaro)", 2),
        ("Invasive Eupatorium adenophorum (Banmara)", 1),
    ]
    for sp, cnt in beta_species:
        writer.writerow(["PLOT-B1", "Site Beta (Disturbed Pine)", sp.split(" (")[0], sp, cnt])

# 17. invasive_weed_chitwan_data.csv
with open(os.path.join(base, "invasive_weed_chitwan_data.csv"), "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Survey_Year", "Total_Grassland_Surveyed_Hectares", "Mikania_Covered_Hectares", "Lantana_Covered_Hectares", "Native_Forage_Grass_Hectares", "Rhino_Encounter_Index"])
    years = [
        (2015, 28000, 4200, 1800, 22000, 4.2),
        (2017, 28000, 5100, 2100, 20800, 3.9),
        (2019, 28000, 6400, 2450, 19150, 3.5),
        (2021, 28000, 7650, 2800, 17550, 3.1),
        (2024, 28000, 8900, 3200, 15900, 2.7),
    ]
    for y, tot, mik, lan, nat, enc in years:
        writer.writerow([y, tot, mik, lan, nat, enc])

print("All 17 educational junior datasets and templates created successfully in public/resources/junior/!")
