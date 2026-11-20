import re

def standardize_seeder(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        text = f.read()

    # 1. Update task array elements:
    # First, let's remove any passing_score and is_required lines
    text = re.sub(r"\s*'passing_score'\s*=>\s*\d+,", "", text)
    text = re.sub(r"\s*'is_required'\s*=>\s*true,", "", text)
    text = re.sub(r"'estimated_hours'\s*=>\s*\d+,", "'estimated_hours' => '3-4 hours',", text)

    # 2. Add submission_type and submission_config if not present
    # Replace 'due_in_days' => 3, with:
    # 'due_in_days' => 3,
    # 'submission_type' => 'file_upload',
    # 'submission_config' => [
    #     'type' => 'file_upload',
    #     'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
    #     'maxFileSizeMb' => 25,
    # ],
    def sub_repl(m):
        days = m.group(1)
        return f"""'due_in_days' => {days},
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],"""

    text = re.sub(r"'due_in_days'\s*=>\s*(\d+),", sub_repl, text)

    # 3. Deliverables: convert simple string list to array of objects if needed
    # ['Deliv 1', 'Deliv 2'] -> [['id' => 'd1', 'title' => 'Deliv 1', 'description' => 'Deliv 1', 'required' => true], ...]
    def deliv_repl(m):
        items_str = m.group(1)
        # find all quoted strings
        items = re.findall(r"['\"](.*?)['\"]", items_str)
        if not items or 'id' in items_str:
            return m.group(0) # already formatted
        lines = []
        for i, it in enumerate(items, 1):
            lines.append(f"                    ['id' => 'd{i}', 'title' => '{it}', 'description' => '{it}', 'required' => true],")
        return "'deliverables' => [\n" + "\n".join(lines) + "\n                ],"

    text = re.sub(r"'deliverables'\s*=>\s*\[(.*?)\]\s*,", deliv_repl, text, flags=re.DOTALL)

    # 4. Rubric: convert criteria/weight to id/title/description/maxScore
    # ['criteria' => '...', 'weight' => '40%', 'description' => '...']
    def rubric_repl(m):
        rubric_str = m.group(1)
        if 'maxScore' in rubric_str:
            return m.group(0)
        # Parse individual items
        items = re.findall(r"\[\s*'criteria'\s*=>\s*'(.*?)',\s*'weight'\s*=>\s*'(.*?)%',\s*'description'\s*=>\s*'(.*?)'\s*\]", rubric_str)
        if not items:
            return m.group(0)
        lines = []
        for i, (crit, wt, desc) in enumerate(items, 1):
            score = int(wt) if wt.isdigit() else 25
            lines.append(f"                    ['id' => 'r{i}', 'title' => '{crit}', 'description' => '{desc}', 'maxScore' => {score}],")
        return "'rubric' => [\n" + "\n".join(lines) + "\n                ],"

    text = re.sub(r"'rubric'\s*=>\s*\[(.*?)\]\s*,", rubric_repl, text, flags=re.DOTALL)

    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(text)
    print(f"Standardized {file_path}")

standardize_seeder('database/seeders/JuniorMathematicsDataAnalyticsCurriculumSeeder.php')
standardize_seeder('database/seeders/JuniorBiologyLifeScienceCurriculumSeeder.php')
