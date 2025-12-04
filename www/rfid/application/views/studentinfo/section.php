<h2>Students in Section: <?= $section ?></h2>

<?php if(!empty($students)): ?>
    <ul>
        <?php foreach($students as $student): ?>
            <li><?= $student->first_name . ' ' . $student->last_name ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No students yet in this section.</p>
<?php endif; ?>
