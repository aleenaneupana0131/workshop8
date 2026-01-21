<!DOCTYPE html>
<html>
<head>
    <title><?php echo $__env->yieldContent('title'); ?></title>
</head>
<body>
    <h2>Simple Employee </h2>
    <hr>
    <?php echo $__env->yieldContent('content'); ?>
</body>
</html>

<!-- Inside the <style> tag of layout.blade.php -->
<style>
    /* ... previous styles ... */

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #2c3e50;
        color: white;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    tr:hover {
        background-color: #f9f9f9;
    }

    /* Skills tags inside table cell */
    .skill-tag {
        display: inline-block;
        background: #e1f5fe;
        color: #0288d1;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        margin: 2px;
        border: 1px solid #b3e5fc;
    }

    .action-links {
        display: flex;
        gap: 10px;
    }
</style><?php /**PATH C:\xampp\htdocs\herald sem 3\week8\workshop8\app\views/layout.blade.php ENDPATH**/ ?>