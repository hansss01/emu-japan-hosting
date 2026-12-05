<div class="row g-3 mb-4">

    <!-- Active Users -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">

                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <span class="text-muted small">
                            Active Users
                        </span>

                        <h3 class="fw-bold mt-2 mb-1">
                            <?= number_format($analytics['active_users'] ?? 0) ?>
                        </h3>

                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i>
                            <?= number_format($analytics['active_users_growth'] ?? 0, 1) ?>%
                        </small>
                    </div>

                    <div class="stat-icon-wrapper
                                bg-primary-subtle
                                text-primary
                                rounded-circle
                                p-3">

                        <i class="bi bi-people fs-5"></i>

                    </div>

                </div>

            </div>
        </div>
    </div>


    <!-- Learning Activity -->
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card border-0 shadow-sm rounded-3 h-100">

            <div class="card-body p-3">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="text-muted small">
                            Aktivitas Belajar
                        </span>

                        <h3 class="fw-bold mt-2 mb-1">
                            <?= number_format($analytics['learning_activity'] ?? 0) ?>
                        </h3>

                        <small class="text-muted">
                            aktivitas
                        </small>

                    </div>

                    <div class="stat-icon-wrapper
                                bg-success-subtle
                                text-success
                                rounded-circle
                                p-3">

                        <i class="bi bi-activity fs-5"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Quiz Attempts -->
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card border-0 shadow-sm rounded-3 h-100">

            <div class="card-body p-3">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="text-muted small">
                            Quiz Attempts
                        </span>

                        <h3 class="fw-bold mt-2 mb-1">
                            <?= number_format($analytics['quiz_attempts'] ?? 0) ?>
                        </h3>

                        <small class="text-muted">
                            pengerjaan
                        </small>

                    </div>

                    <div class="stat-icon-wrapper
                                bg-warning-subtle
                                text-warning
                                rounded-circle
                                p-3">

                        <i class="bi bi-patch-question fs-5"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Completion -->
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card border-0 shadow-sm rounded-3 h-100">

            <div class="card-body p-3">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="text-muted small">
                            Completion Rate
                        </span>

                        <h3 class="fw-bold mt-2 mb-1">
                            <?= number_format($analytics['completion_rate'] ?? 0, 1) ?>%
                        </h3>

                        <small class="text-info">
                            Progress belajar
                        </small>

                    </div>

                    <div class="stat-icon-wrapper
                                bg-info-subtle
                                text-info
                                rounded-circle
                                p-3">

                        <i class="bi bi-check2-circle fs-5"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>