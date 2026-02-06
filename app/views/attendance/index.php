<section class="content-header">
    <h1>Attendance</h1>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-md-6">

                <!-- Clock -->
                <div id="clock"
                     class="text-center display-3 font-weight-bold mb-4">
                </div>

                <div class="row">

                        <!-- Tap In -->
                        <div class="col-md-6">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="file"
                                    name="photo"
                                    accept="image/*"
                                    class="form-control"
                                    required>

                                <button type="submit"
                                        name="status"
                                        value="Tap in"
                                        class="btn btn-success btn-block btn-lg mt-2"
                                        <?= $hasTapIn ? 'disabled' : '' ?>>
                                    Tap In
                                </button>
                            </form>
                        </div>

                        <!-- Tap Out -->
                        <div class="col-md-6">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="file"
                                    name="photo"
                                    accept="image/*"
                                    class="form-control"
                                    required>

                                <button type="submit"
                                        name="status"
                                        value="Tap out"
                                        class="btn btn-danger btn-block btn-lg mt-2"
                                        <?= (!$hasTapIn || $hasTapOut) ? 'disabled' : '' ?>>
                                    Tap Out
                                </button>
                            </form>
                        </div>

                </div>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-info text-center mt-4">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const clock = document.getElementById('clock');
    function updateClock() {
        clock.textContent = new Date().toLocaleTimeString('en-GB');
    }
    updateClock();
    setInterval(updateClock, 1000);
})();
</script>
