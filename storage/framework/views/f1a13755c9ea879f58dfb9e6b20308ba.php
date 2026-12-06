<?php $__env->startSection('title', $update->title . ' | ' . $project->name); ?>

<?php $__env->startSection('hero'); ?>
    

    <div class="report-hero-content">

        <a href="<?php echo e(url('project-report/' . request()->segment(2) . '/updates')); ?>" class="ud-back-link">

            <i class="bi bi-arrow-left"></i>
            Back to update archive

        </a>

        <div class="report-eyebrow mt-3">
            <span></span>
            Project Development Update
        </div>

        <h1><?php echo e($update->title); ?></h1>

        <div class="report-hero-meta">

            <span>
                <i class="bi bi-buildings"></i>
                <?php echo e($project->name); ?>

            </span>

            <span>
                <i class="bi bi-calendar3"></i>
                <?php echo e($update->published_at?->format('d M Y, h:i A') ?? 'Publication date unavailable'); ?>

            </span>

        </div>

    </div>

    <div class="report-hero-icon">
        <i class="bi bi-file-earmark-text"></i>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <style>
        /* =====================================================
               BNI PLC | PROJECT UPDATE DETAILS
            ===================================================== */

        .update-details-page {
            --ud-navy: #0b2542;
            --ud-navy-light: #12395d;
            --ud-teal: #16a98f;
            --ud-teal-dark: #0c8977;
            --ud-gold: #d7b65d;
            --ud-ink: #182f45;
            --ud-muted: #718397;
            --ud-line: #e7edf2;
            --ud-soft: #f3f6f9;
            --ud-soft-teal: #e8f7f3;

            width: 100%;
            min-width: 0;
            color: var(--ud-ink);
            font-family: "DM Sans", sans-serif;
        }

        .update-details-page *,
        .update-details-page *::before,
        .update-details-page *::after {
            box-sizing: border-box;
        }

        /* =====================================================
               HERO INTEGRATION
            ===================================================== */

        .update-details-page .report-hero {
            align-items: center;
        }

        .ud-back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ud-teal-dark);
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: color .2s ease;
        }

        .ud-back-link:hover {
            color: var(--ud-navy);
        }

        .ud-back-link i {
            font-size: 12px;
        }

        .update-details-page .report-hero-icon {
            flex: none;
        }

        /* =====================================================
               COMMON CARD
            ===================================================== */

        .ud-card {
            min-width: 0;
            padding: 25px;
            background: #fff;
            border: 1px solid var(--ud-line);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(14, 42, 68, .035);
        }

        .ud-eyebrow {
            color: var(--ud-teal-dark);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .ud-heading {
            color: var(--ud-navy);
            font: 800 18px/1.4 "Manrope", sans-serif;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .ud-subtitle {
            color: var(--ud-muted);
            font-size: 11px;
            line-height: 1.7;
            margin: 5px 0 0;
        }

        /* =====================================================
               UPDATE METADATA
            ===================================================== */

        .ud-meta-grid {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .ud-meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            color: #087d6b;
            background: var(--ud-soft-teal);
            border: 1px solid #d2eee6;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .ud-meta-badge i {
            font-size: 12px;
        }

        .ud-meta-badge.activity {
            color: #476d91;
            background: #eef4f9;
            border-color: #dce8f1;
        }

        /* =====================================================
               UPDATE CONTENT
            ===================================================== */

        .ud-content-card {
            position: relative;
            overflow: hidden;
        }

        .ud-content-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--ud-teal), var(--ud-gold));
        }

        .ud-content-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--ud-line);
        }

        .ud-content-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--ud-navy);
            font: 800 14px "Manrope", sans-serif;
        }

        .ud-content-label i {
            color: var(--ud-teal);
            font-size: 17px;
        }

        .ud-content-date {
            color: var(--ud-muted);
            font-size: 10px;
            white-space: nowrap;
        }

        .ud-content-body {
            color: #52677b;
            font-size: 12px;
            line-height: 2;
            white-space: pre-line;
            overflow-wrap: anywhere;
            padding-top: 20px;
        }

        /* =====================================================
               REPORTED COMPLETION
            ===================================================== */

        .ud-completion {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: 24px;
            padding: 19px 20px;
            background: linear-gradient(110deg, #f0faf7, #f8fcfb);
            border: 1px solid #d9eee8;
            border-radius: 11px;
        }

        .ud-completion-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .ud-completion-icon {
            flex: none;
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            color: var(--ud-teal-dark);
            background: #dff3ed;
            border-radius: 11px;
            font-size: 17px;
        }

        .ud-completion-label {
            color: var(--ud-muted);
            font-size: 10px;
            margin-bottom: 3px;
        }

        .ud-completion-title {
            color: var(--ud-navy);
            font-size: 12px;
            font-weight: 800;
        }

        .ud-completion-value {
            color: var(--ud-teal-dark);
            font: 800 24px "Manrope", sans-serif;
            white-space: nowrap;
        }

        /* =====================================================
               ATTACHMENTS
            ===================================================== */

        .ud-attachments-section {
            margin-top: 25px;
        }

        .ud-section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .ud-section-heading h2 {
            color: var(--ud-navy);
            font: 800 18px/1.4 "Manrope", sans-serif;
            margin: 0;
        }

        .ud-section-heading p {
            color: var(--ud-muted);
            font-size: 10px;
            margin: 5px 0 0;
        }

        .ud-attachment-count {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            color: #087d6b;
            background: var(--ud-soft-teal);
            border: 1px solid #d2eee6;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
        }

        .ud-attachment-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .ud-attachment {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 15px;
            color: var(--ud-ink);
            background: #fff;
            border: 1px solid var(--ud-line);
            border-radius: 11px;
            text-decoration: none;
            transition: border-color .2s ease, background .2s ease, transform .2s ease;
        }

        .ud-attachment:hover {
            color: var(--ud-navy);
            background: #f8fcfb;
            border-color: #a9ded1;
            transform: translateY(-2px);
        }

        .ud-file-icon {
            flex: none;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: var(--ud-teal-dark);
            background: var(--ud-soft-teal);
            border-radius: 10px;
            font-size: 18px;
        }

        .ud-file-info {
            flex: 1;
            min-width: 0;
        }

        .ud-file-name {
            color: var(--ud-navy);
            font-size: 11px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .ud-file-description {
            color: #94a2af;
            font-size: 9px;
            margin-top: 3px;
        }

        .ud-file-download {
            flex: none;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            color: var(--ud-teal-dark);
            background: #f0faf7;
            border-radius: 8px;
            font-size: 13px;
        }

        /* =====================================================
               RESPONSIVE
            ===================================================== */

        @media (max-width: 767.98px) {
            .ud-card {
                padding: 20px;
            }

            .ud-attachment-list {
                grid-template-columns: 1fr;
            }

            .ud-content-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
            }
        }

        @media (max-width: 575.98px) {
            .ud-card {
                padding: 17px;
                border-radius: 11px;
            }

            .ud-meta-grid {
                gap: 8px;
                margin-bottom: 18px;
            }

            .ud-meta-badge {
                font-size: 9px;
                padding: 7px 10px;
            }

            .ud-heading {
                font-size: 16px;
            }

            .ud-content-body {
                font-size: 11px;
                line-height: 1.85;
            }

            .ud-completion {
                align-items: flex-start;
                padding: 15px;
                gap: 10px;
            }

            .ud-completion-value {
                font-size: 21px;
            }

            .ud-section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .ud-attachment {
                padding: 12px;
                gap: 9px;
            }

            .ud-file-icon {
                width: 38px;
                height: 38px;
                font-size: 16px;
            }
        }

        @media (max-width: 359px) {
            .ud-completion {
                flex-direction: column;
            }

            .ud-completion-value {
                padding-left: 52px;
            }

            .ud-attachment {
                gap: 8px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .update-details-page *,
            .update-details-page *::before,
            .update-details-page *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>

    <div class="update-details-page">

        

        <article class="ud-card ud-content-card">

            <div class="ud-content-header">

                <div class="ud-content-label">
                    <i class="bi bi-file-earmark-richtext"></i>
                    Update details
                </div>

                <div class="ud-content-date">
                    <i class="bi bi-clock-history me-1"></i>
                    <?php echo e($update->published_at?->format('d M Y, h:i A') ?? 'Publication date unavailable'); ?>

                </div>

            </div>

            

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->category || $update->activity): ?>
                <div class="ud-meta-grid mt-3">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->category): ?>
                        <span class="ud-meta-badge">
                            <i class="bi bi-layers"></i>
                            <?php echo e($update->category->name); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->activity): ?>
                        <span class="ud-meta-badge activity">
                            <i class="bi bi-list-check"></i>
                            <?php echo e($update->activity->name); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            

            <div class="ud-content-body"><?php echo e($update->body); ?></div>

            

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->proposed_completion !== null): ?>
                <?php
                    $reportedCompletion = min(100, max(0, (float) $update->proposed_completion));
                ?>

                <div class="ud-completion">

                    <div class="ud-completion-info">

                        <div class="ud-completion-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>

                        <div>
                            <div class="ud-completion-label">
                                Progress measurement
                            </div>

                            <div class="ud-completion-title">
                                Reported activity completion
                            </div>
                        </div>

                    </div>

                    <div class="ud-completion-value">
                        <?php echo e(number_format((float) $update->proposed_completion, 1)); ?>%
                    </div>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </article>

        

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($update->attachments->isNotEmpty()): ?>

            <section class="ud-attachments-section">

                <div class="ud-section-heading">

                    <div>
                        <div class="ud-eyebrow">Project documentation</div>
                        <h2>Supporting documents and photographs</h2>
                        <p>Files attached to this project development update.</p>
                    </div>

                    <span class="ud-attachment-count">
                        <i class="bi bi-paperclip"></i>
                        <?php echo e($update->attachments->count()); ?> Files
                    </span>

                </div>

                <div class="ud-attachment-list">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $update->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="ud-attachment"
                            href="<?php echo e(url('project-report/' . request()->segment(2) . '/attachments/' . $attachment->id)); ?>">

                            <div class="ud-file-icon">
                                <i class="bi bi-file-earmark-arrow-down"></i>
                            </div>

                            <div class="ud-file-info">

                                <div class="ud-file-name">
                                    <?php echo e($attachment->original_name); ?>

                                </div>

                                <div class="ud-file-description">
                                    Supporting project document
                                </div>

                            </div>

                            <div class="ud-file-download">
                                <i class="bi bi-download"></i>
                            </div>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </section>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Herd\bni-project-track\resources\views/reports/update.blade.php ENDPATH**/ ?>