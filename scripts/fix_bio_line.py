with open('database/seeders/JuniorBiologyLifeScienceCurriculumSeeder.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

new_lines = []
for line in lines:
    if "Simpson\\" in line:
        line = "                    ['id' => 'd1', 'title' => 'Spreadsheet tab with complete mathematical derivation of Simpson\\'s Diversity Index', 'description' => 'Spreadsheet tab with complete mathematical derivation of Simpson\\'s Diversity Index', 'required' => true],\n"
    if "['criteria' => 'Mathematical Derivation', 'weight' => '40%', 'description' => 'Correct formulaic execution of Simpson" in line:
        line = "                    ['id' => 'r1', 'title' => 'Mathematical Derivation', 'description' => 'Correct formulaic execution of Simpson\\'s D and 1-D', 'maxScore' => 40],\n"
    new_lines.append(line)

with open('database/seeders/JuniorBiologyLifeScienceCurriculumSeeder.php', 'w', encoding='utf-8') as f:
    f.writelines(new_lines)
print("Fixed lines in JuniorBiologyLifeScienceCurriculumSeeder.php")
