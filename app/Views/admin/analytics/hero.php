<div class="analytics-hero mb-4">

    <div class="d-flex flex-column flex-lg-row
                justify-content-between
                align-items-lg-center gap-3">

        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="mb-0 fw-bold text-dark">
                    Analytics
                </h4>

                <span class="badge bg-danger-subtle text-danger">
                    Admin
                </span>
            </div>

            <p class="text-muted small mb-0">
                Analisis perkembangan pengguna dan aktivitas pembelajaran
                EMU Japan.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">

            <select
                class="form-select form-select-sm"
                id="analyticsPeriod"
                style="width: 150px;"
            >
                <option value="7">7 hari terakhir</option>
                <option value="30" selected>30 hari terakhir</option>
                <option value="90">90 hari terakhir</option>
                <option value="365">1 tahun</option>
            </select>

            <button
                type="button"
                class="btn btn-light btn-sm border"
                id="refreshAnalytics"
            >
                <i class="bi bi-arrow-clockwise me-1"></i>
                Refresh
            </button>

        </div>

    </div>

</div>