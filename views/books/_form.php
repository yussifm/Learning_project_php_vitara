<?php

/*
|--------------------------------------------------------------------------
| Shared Book Form Fields Partial (views/books/_form.php)
|--------------------------------------------------------------------------
| Reused by both create.view.php and edit.view.php so we do not duplicate
| input markup or validation error rendering across two templates.
*/

/** @var array<string, string> $errors */
/** @var array<string, mixed>|null $book */

// Priority order for pre-filling each field:
// 1) Flashed old() input (if validation failed on submit), 2) Existing $book value (edit mode), 3) Default.
$titleValue = old('title', $book['title'] ?? '');
$authorValue = old('author', $book['author'] ?? '');
$yearValue = old('published_year', isset($book['published_year']) ? (string) $book['published_year'] : '');
$statusValue = old('status', $book['status'] ?? 'want_to_read');
$ratingValue = old('rating', isset($book['rating']) ? (string) $book['rating'] : '');
$notesValue = old('notes', $book['notes'] ?? '');
?>

<div class="field">
    <label class="field-label" for="title">Book Title</label>
    <?php // Always escape value="..." attributes with e() so quotes in a title cannot break HTML. ?>
    <input
        id="title"
        name="title"
        type="text"
        class="input"
        required
        maxlength="180"
        value="<?= e((string) $titleValue) ?>"
        placeholder="e.g. Clean Architecture"
    >
    <?php // Render server-side validation error message if this field failed. ?>
    <?php if (isset($errors['title'])) : ?>
        <p class="field-error"><?= e($errors['title']) ?></p>
    <?php endif; ?>
</div>

<div class="form-row">
    <div class="field">
        <label class="field-label" for="author">Author</label>
        <input
            id="author"
            name="author"
            type="text"
            class="input"
            required
            maxlength="120"
            value="<?= e((string) $authorValue) ?>"
            placeholder="e.g. Robert C. Martin"
        >
        <?php if (isset($errors['author'])) : ?>
            <p class="field-error"><?= e($errors['author']) ?></p>
        <?php endif; ?>
    </div>

    <div class="field">
        <label class="field-label" for="published_year">Published Year <span class="field-hint">(optional)</span></label>
        <input
            id="published_year"
            name="published_year"
            type="number"
            min="1450"
            max="2100"
            class="input"
            value="<?= e((string) $yearValue) ?>"
            placeholder="e.g. 2017"
        >
        <?php if (isset($errors['published_year'])) : ?>
            <p class="field-error"><?= e($errors['published_year']) ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="form-row">
    <div class="field">
        <label class="field-label" for="status">Reading Status</label>
        <select id="status" name="status" class="select" required>
            <?php // Print "selected" on whichever option matches $statusValue. ?>
            <option value="want_to_read" <?= $statusValue === 'want_to_read' ? 'selected' : '' ?>>Want to Read</option>
            <option value="reading" <?= $statusValue === 'reading' ? 'selected' : '' ?>>Reading</option>
            <option value="finished" <?= $statusValue === 'finished' ? 'selected' : '' ?>>Finished</option>
        </select>
        <?php if (isset($errors['status'])) : ?>
            <p class="field-error"><?= e($errors['status']) ?></p>
        <?php endif; ?>
    </div>

    <div class="field">
        <label class="field-label" for="rating">Rating <span class="field-hint">(optional, 1-5)</span></label>
        <select id="rating" name="rating" class="select">
            <option value="" <?= (string) $ratingValue === '' ? 'selected' : '' ?>>Unrated</option>
            <?php // Loop downward from 5 to 1 to render rating options cleanly. ?>
            <?php for ($r = 5; $r >= 1; $r--) : ?>
                <option value="<?= $r ?>" <?= (string) $ratingValue === (string) $r ? 'selected' : '' ?>>
                    <?= $r ?> / 5
                </option>
            <?php endfor; ?>
        </select>
        <?php if (isset($errors['rating'])) : ?>
            <p class="field-error"><?= e($errors['rating']) ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="field">
    <label class="field-label" for="notes">Takeaways &amp; Notes <span class="field-hint">(optional)</span></label>
    <?php // Textareas place their content between tags, still escaped with e() to stop XSS. ?>
    <textarea
        id="notes"
        name="notes"
        class="textarea"
        maxlength="2000"
        placeholder="Key ideas, favorite chapters, or why this book is on your shelf..."
    ><?= e((string) $notesValue) ?></textarea>
    <?php if (isset($errors['notes'])) : ?>
        <p class="field-error"><?= e($errors['notes']) ?></p>
    <?php endif; ?>
</div>
