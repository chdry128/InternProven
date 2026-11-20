import re
import os

files = [
    'database/seeders/JuniorEnvironmentalScienceCurriculumSeeder.php',
    'database/seeders/JuniorMathematicsDataAnalyticsCurriculumSeeder.php',
    'database/seeders/JuniorBiologyLifeScienceCurriculumSeeder.php'
]

# We need to test each file with php -l (syntax check)
for file_path in files:
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # In PHP double-quoted strings, any unescaped $ followed by a letter or { is considered a variable.
    # To be completely safe and avoid any unintended variable interpolation,
    # let's look at strings assigned to 'instructions', 'background_context', 'description', 'short_description'.
    # Even better: In PHP, if we escape `$` as `\$` in double-quoted strings where it is NOT a PHP variable (like $this, $internship, $taskData, $tasks, $actualCount, $task_number), PHP will treat it as a literal '$'.
    # In PHP code:
    # Variables that are valid PHP in the seeder: $internship, $tasks, $taskData, $actualCount, $internshipId, $this
    # Everything else starting with $ inside a string should be \$!
    
    # Let's see: if we find $ not preceded by \ and not one of the valid PHP variable names:
    valid_vars = {'internship', 'tasks', 'taskData', 'actualCount', 'internshipId', 'this'}
    
    def replacer(match):
        prefix = match.group(1) # check if preceded by backslash
        var_name = match.group(2)
        if prefix == '\\':
            return match.group(0) # already escaped
        if var_name in valid_vars:
            return match.group(0) # genuine PHP variable
        # Otherwise escape it!
        return prefix + '\\$' + var_name

    # Pattern: ([^\\]|^)\$([a-zA-Z_\x7f-\xff][a-zA-Z0-9_\x7f-\xff]*)
    new_content = re.sub(r'([^\\]|^)\$([a-zA-Z_\x7f-\xff][a-zA-Z0-9_\x7f-\xff]*)', replacer, content)
    
    # Also handle ${...} if any
    new_content = re.sub(r'([^\\]|^)\$\{', r'\1\\${', new_content)

    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(new_content)
    print(f"Processed {file_path}")

