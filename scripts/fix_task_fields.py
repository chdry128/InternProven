import re

def fix_task_fields(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Replace 'passing_score' => ... and 'is_required' => ...
    # And add submission_type if not present
    # Pattern to find:
    # 'estimated_hours' => \d+,
    # 'due_in_days' => \d+,
    # 'passing_score' => \d+,
    # 'is_required' => true,
    
    # We want:
    # 'estimated_hours' => '3-4 hours',
    # 'due_in_days' => 3,
    # 'submission_type' => 'mixed',
    # 'submission_config' => [
    #     'allowed_file_types' => ['pdf', 'xlsx', 'csv', 'docx', 'png', 'jpg'],
    #     'max_file_size_mb' => 25,
    # ],

    content = re.sub(
        r"'estimated_hours'\s*=>\s*\d+,\s*'due_in_days'\s*=>\s*(\d+),\s*'passing_score'\s*=>\s*\d+,\s*'is_required'\s*=>\s*true,",
        r"""'estimated_hours' => '3-4 hours',
                'due_in_days' => \1,
                'submission_type' => 'mixed',
                'submission_config' => [
                    'allowed_file_types' => ['pdf', 'xlsx', 'csv', 'docx', 'png', 'jpg'],
                    'max_file_size_mb' => 25,
                ],""",
        content
    )

    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Updated {file_path}")

fix_task_fields('database/seeders/JuniorMathematicsDataAnalyticsCurriculumSeeder.php')
fix_task_fields('database/seeders/JuniorBiologyLifeScienceCurriculumSeeder.php')
