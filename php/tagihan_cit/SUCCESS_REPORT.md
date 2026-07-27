# Word Template Processing Success Report

## Objective
Fix data visibility issues in `PhpWord\TemplateProcessor` where placeholders like `{TOTAL_PREMI_CIT}` and table rows were not being populated or were showing as "0".

## Key Challenges & Solutions

### 1. Broken XML Placeholders
**Problem:** Microsoft Word often breaks placeholders into multiple XML tags (e.g., `{<w:t>VAR</w:t>}`), making them invisible to the `setValue()` function.
**Solution:** Implemented a pre-processing step using `ZipArchive` to read `word/document.xml` and use a regex to strip XML tags found within curly braces, joining the fragmented placeholder.

### 2. Placeholder Format Mismatch
**Problem:** The template used the `{VAR}` format, but `PhpWord\TemplateProcessor` natively expects `${VAR}`.
**Solution:** Added a secondary pre-processing regex to convert all cleaned `{VAR}` placeholders into `${VAR}` format before initializing the `TemplateProcessor`.

### 3. Premature Variable Initialization
**Problem:** `TOTAL_PREMI_CIT` was being initialized to '0' in a global array and replaced in the template before the actual loop calculation occurred.
**Solution:** Removed the premature initialization and ensured totals were calculated and formatted *after* the row cloning loop, then replaced using a final `setValue()` call.

### 4. Row Cloning Failures
**Problem:** `cloneRow()` requires the exact placeholder name (without `${}`) and is sensitive to XML structure.
**Solution:** Standardized the XML first, then used `cloneRow('NUM', count)` followed by indexed `setValue("VAR#$index", value)` calls.

## Final Workflow
1. **Copy** template to temp file.
2. **Open ZIP**, read `word/document.xml`.
3. **Regex 1:** Join broken curly braces.
4. **Regex 2:** Convert `{}` to `${}`.
5. **Save XML** back to ZIP.
6. **Initialize** `TemplateProcessor` on the modified ZIP.
7. **Perform** `setValue` and `cloneRow` operations.
