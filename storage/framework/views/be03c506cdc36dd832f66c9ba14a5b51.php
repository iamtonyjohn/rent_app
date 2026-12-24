<?php $__env->startSection('content'); ?>
    <h3>Members</h3>



    <!-- Add Member Form -->
    <div class="card shadow-sm p-3 mt-3 mb-4">
        <h5>Add New Member</h5>
        <form method="POST" action="<?php echo e(route('admin.members.store')); ?>" enctype="multipart/form-data" class="row g-2 mt-1">
            <?php echo csrf_field(); ?>
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="phone" class="form-control" placeholder="Phone (10 digits)" required>
            </div>
            <div class="col-md-4">
                <input type="password" name="password" class="form-control" placeholder="Login Password" required>
            </div>

            <div class="col-md-4">
                <select name="house_id" class="form-select" required>
                    <option value="">Select House</option>
                    <?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $house): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($house->id); ?>">House <?php echo e($house->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="job_details" class="form-control" placeholder="Job Details">
            </div>
            <div class="col-md-4">
                <input type="number" name="advance_amount" class="form-control" placeholder="Advance Amount ₹ (optional)">
            </div>

            <div class="col-md-4">
                <input type="text" name="emergency_name" class="form-control" placeholder="Emergency Contact Name">
            </div>
            <div class="col-md-4">
                <input type="text" name="emergency_phone" class="form-control" placeholder="Emergency Phone">
            </div>
            <div class="col-md-4">
                <input type="text" name="aadhaar_last4" class="form-control" placeholder="Aadhaar Last 4 Digits"
                    maxlength="4" required>
            </div>

            <div class="col-md-4">
                <label class="small text-muted">Joined Date</label>
                <input type="date" name="joined_on" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="small text-muted">Upload Masked Aadhaar</label>
                <input type="file" name="aadhaar_file" class="form-control" accept=".pdf,.jpg,.png">
            </div>
            <div class="col-md-4">
                <label class="small text-muted">Upload Job Letter</label>
                <input type="file" name="job_letter_file" class="form-control" accept=".pdf,.jpg,.png">
            </div>

            <div class="col-12 mt-3">
                <button class="btn btn-primary">Save Member</button>
            </div>
        </form>
    </div>

    <!-- Members List -->
    <div class="card shadow-sm p-3">
        <h5>All Members</h5>
        <div class="table-responsive mt-2">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>House</th>
                        <th>Job</th>
                        <th>Advance</th>
                        <th>Docs</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($m->user->name ?? '-'); ?> <?php if (! ($m->isActive())): ?><span class="badge bg-secondary">Left <?php echo e($m->left_on); ?></span><?php endif; ?></td>
                            <td><?php echo e($m->user->phone ?? '-'); ?></td>
                            <td>House <?php echo e($m->house->name ?? '-'); ?></td>
                            <td><?php echo e($m->job_details ?? '-'); ?></td>
                            <td>₹<?php echo e(number_format($m->advance_amount)); ?></td>
                            <td>
                                <?php $__currentLoopData = ['aadhaar' => 'Aadhaar', 'job_letter' => 'Job Letter']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($m->documents->where('type', $type)->count()): ?>
                                        <a href="<?php echo e(route('documents.view', [$m->id, $type])); ?>" target="_blank"
                                            class="btn btn-sm btn-outline-primary me-1">View <?php echo e($label); ?></a>
                                        <a href="<?php echo e(route('documents.download', [$m->id, $type])); ?>"
                                            class="btn btn-sm btn-outline-secondary me-2">Download <?php echo e($label); ?></a>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td class="text-nowrap">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editMember<?php echo e($m->id); ?>">Edit</button>
                                <form method="POST" action="<?php echo e(route('admin.members.destroy', $m)); ?>" class="d-inline" onsubmit="return confirm('Delete this member and their login?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <tr class="collapse" id="editMember<?php echo e($m->id); ?>">
                            <td colspan="7" class="bg-light">
                                <form method="POST" action="<?php echo e(route('admin.members.update', $m)); ?>" enctype="multipart/form-data" class="row g-2">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <div class="col-md-3"><label class="small">Name</label><input type="text" name="name" class="form-control" value="<?php echo e($m->user->name); ?>" required></div>
                                    <div class="col-md-3"><label class="small">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo e($m->user->phone); ?>" required></div>
                                    <div class="col-md-3"><label class="small">New password</label><input type="password" name="password" class="form-control" placeholder="Leave blank to keep" autocomplete="new-password"></div>
                                    <div class="col-md-3"><label class="small">House</label>
                                        <select name="house_id" class="form-select" required>
                                            <option value="">Select House</option>
                                            <?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $house): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($house->id); ?>" <?php if($house->id === $m->house_id): echo 'selected'; endif; ?>>House <?php echo e($house->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3"><label class="small">Job details</label><input type="text" name="job_details" class="form-control" value="<?php echo e($m->job_details); ?>"></div>
                                    <div class="col-md-3"><label class="small">Advance ₹</label><input type="number" name="advance_amount" class="form-control" value="<?php echo e($m->advance_amount); ?>" min="0"></div>
                                    <div class="col-md-3"><label class="small">Emergency name</label><input type="text" name="emergency_name" class="form-control" value="<?php echo e($m->emergency_name); ?>"></div>
                                    <div class="col-md-3"><label class="small">Emergency phone</label><input type="text" name="emergency_phone" class="form-control" value="<?php echo e($m->emergency_phone); ?>"></div>
                                    <div class="col-md-2"><label class="small">Aadhaar last 4</label><input type="text" name="aadhaar_last4" class="form-control" value="<?php echo e($m->aadhaar_last4); ?>" maxlength="4" required></div>
                                    <div class="col-md-2"><label class="small">Joined on</label><input type="date" name="joined_on" class="form-control" value="<?php echo e($m->joined_on); ?>" required></div>
                                    <div class="col-md-2"><label class="small">Left on</label><input type="date" name="left_on" class="form-control" value="<?php echo e($m->left_on); ?>"></div>
                                    <div class="col-md-3"><label class="small">Replace Aadhaar</label><input type="file" name="aadhaar_file" class="form-control" accept=".pdf,.jpg,.png"></div>
                                    <div class="col-md-3"><label class="small">Replace job letter</label><input type="file" name="job_letter_file" class="form-control" accept=".pdf,.jpg,.png"></div>
                                    <div class="col-12"><button class="btn btn-success">Save changes</button></div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\rent-app\resources\views/admin/members/index.blade.php ENDPATH**/ ?>