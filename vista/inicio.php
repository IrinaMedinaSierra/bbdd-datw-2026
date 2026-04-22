<?php include_once "header.php"; ?>

<main class="container py-5">
    <section class="row align-items-center g-5 py-lg-5">
        <div class="col-12 col-lg-6">
            <span class="badge text-bg-primary mb-3">POO en formularios</span>
            <h1 class="display-5 fw-bold mb-3">Gestion de alumnos y profesores</h1>
            <p class="lead text-secondary mb-4">
                Registra los datos de cada clase desde formularios sencillos, limpios y preparados con Bootstrap.
            </p>
            <div class="d-grid gap-2 d-sm-flex">
                <a href="formularioAlumnos.php" class="btn btn-primary btn-lg px-4">Alta de alumnos</a>
                <a href="formularioProfesor.php" class="btn btn-outline-primary btn-lg px-4">Alta de profesor</a>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="bg-white border rounded shadow-sm p-4 p-md-5 text-center">
                <img src="../publico/img/logo.png" alt="Logo de la academia" class="img-fluid mb-4" style="max-width: 180px;">
                <h2 class="h4 fw-semibold mb-3">Panel de altas</h2>
                <p class="text-secondary mb-0">
                    Elige el formulario que necesitas y completa los datos sin introducir el identificador.
                </p>
            </div>
        </div>
    </section>

</main>

<?php include_once "footer.php"; ?>
