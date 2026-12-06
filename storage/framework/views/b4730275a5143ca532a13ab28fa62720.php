<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Project update published</title></head>
<body style="margin:0;background:#f3f6fa;font-family:Arial,Helvetica,sans-serif;color:#243247;line-height:1.6">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:28px 12px"><tr><td align="center">
<table role="presentation" width="620" cellspacing="0" cellpadding="0" style="max-width:620px;width:100%;background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden">
<tr><td style="background:#0d2b4d;color:#fff;padding:24px 28px"><div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;opacity:.8">BNI ProjectTrack</div><h1 style="font-size:22px;margin:8px 0 0">A project update has been published</h1></td></tr>
<tr><td style="padding:26px 28px">
<p>Dear <?php echo e($project->director_name ?: 'Director'); ?>,</p>
<p>A new update has been published for the following project.</p>
<table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="background:#f7f9fc;border:1px solid #e7edf4;border-radius:8px">
<tr><td style="color:#64748b;width:36%">Project</td><td><strong><?php echo e($project->name); ?></strong></td></tr>
<tr><td style="color:#64748b">Project code</td><td><?php echo e($project->project_code); ?></td></tr>
<tr><td style="color:#64748b">Location</td><td><?php echo e($project->location ?: '—'); ?></td></tr>
<tr><td style="color:#64748b">Update type</td><td><?php echo e(\App\Models\ProjectUpdate::TYPES[$update->update_type] ?? ucfirst($update->update_type)); ?></td></tr>
<tr><td style="color:#64748b">Published</td><td><?php echo e(optional($update->published_at)->format('d M Y, h:i A')); ?></td></tr>
</table>
<h2 style="font-size:18px;margin:24px 0 8px"><?php echo e($update->title); ?></h2>
<div style="white-space:pre-line"><?php echo e($update->body); ?></div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->update_type === 'progress' && $update->proposed_completion !== null): ?>
<p><strong>Updated activity completion:</strong> <?php echo e(number_format((float) $update->proposed_completion, 2)); ?>%</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<p style="margin:26px 0"><a href="<?php echo e($reportUrl); ?>" style="display:inline-block;background:#1db79b;color:#fff;text-decoration:none;font-weight:bold;padding:12px 20px;border-radius:6px">View Director Project Report</a></p>
<p style="font-size:12px;color:#64748b">If the button does not work, copy this URL into your browser:<br><a href="<?php echo e($reportUrl); ?>" style="color:#0d6efd;word-break:break-all"><?php echo e($reportUrl); ?></a></p>
<p style="margin-top:26px">Regards,<br><strong>BNI PLC ProjectTrack</strong></p>
</td></tr></table></td></tr></table>
</body></html>
<?php /**PATH D:\Herd\bni-project-track\resources\views\emails\project-update-published.blade.php ENDPATH**/ ?>