

<?php $__env->startSection('title', 'Employee Database'); ?>

<?php $__env->startSection('content'); ?>
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <p>List of all registered team members.</p>
        <a href="index.php?action=create" class="btn btn-add">+ Add Employee</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Job Title</th>
                <th>Skills</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($employees) > 0): ?>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($e['name']); ?></strong></td>
                    <td><?php echo e($e['title']); ?></td>
                    <td>
                        <?php $__currentLoopData = explode(',', $e['skills']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="skill-tag"><?php echo e(trim($skill)); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td style="text-align: center;">
                        <div class="action-links">
                            <a href="index.php?action=edit&id=<?php echo e($e['id']); ?>" class="btn btn-edit">Edit</a>
                            <a href="index.php?action=delete&id=<?php echo e($e['id']); ?>" 
                               class="btn btn-delete" 
                               onclick="return confirm('Delete this employee?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #7f8c8d;">No employees found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\herald sem 3\week8\workshop8\app\views/employee/index.blade.php ENDPATH**/ ?>