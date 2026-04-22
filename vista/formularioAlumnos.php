<?php
include_once "header.php";
include_once "mostrarMsg.php";

?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <h1 class="mb-4 text-center">Alta de alumno</h1>

            <form action="../controlador/contructorAlumnos.php" method="post" class="border rounded p-4 shadow-sm">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nombre"
                        name="nombre"
                        placeholder="Introduce el nombre"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input
                        type="text"
                        class="form-control"
                        id="apellido"
                        name="apellido"
                        placeholder="Introduce el apellido"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input
                        type="number"
                        class="form-control"
                        id="edad"
                        name="edad"
                        placeholder="Introduce la edad"
                        min="0"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="curso" class="form-label">Curso</label>
                    <input
                        type="text"
                        class="form-control"
                        id="curso"
                        name="curso"
                        placeholder="Introduce el curso"
                        required
                    >
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-between">
                    <a href="inicio.php" class="btn btn-outline-secondary">Volver</a>
                    <button type="submit" class="btn btn-primary">Guardar alumno</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="../publico/js/bootstrap.bundle.min.js"></script>
</body>
</html>
