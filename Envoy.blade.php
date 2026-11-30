@servers(['localhost' => '127.0.0.1'])

{{-- ============================================================
     RETIRED (30 Nov 2026)
     Production runs from release directories and deploys with the
     GitHub Actions "Deploy" workflow (.github/workflows/deploy.yml):
       gh workflow run deploy.yml -R CristianSitov/psifos
     The old in-place task would git-reset a tree nothing serves and
     chown -R the whole folder, locking the deploy user out of
     releases/ and shared/. It now refuses.
     ============================================================ --}}

@task('deploy', ['on' => ['localhost']])
    echo "Envoy deploys are retired: run 'gh workflow run deploy.yml -R CristianSitov/psifos' instead." >&2
    exit 1
@endtask
