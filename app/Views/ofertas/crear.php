<div class="section-header">
    <h1 class="section-title">💼 Publicar Nueva Oferta Laboral</h1>
    <p class="section-sub">Complete el formulario para publicar una nueva vacante</p>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form action="<?= base_url('ofertas/guardar') ?>" method="POST" enctype="multipart/form-data">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="titulo">Título de la Oferta *</label>
                <input type="text" id="titulo" name="titulo" required 
                       placeholder="Ej: Ingeniero de Sistemas Junior">
            </div>

            <div class="form-group">
                <label for="empleador_id">Empleador *</label>
                <input type="number" id="empleador_id" name="empleador_id" required 
                       placeholder="ID del empleador">
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción de la Vacante *</label>
            <textarea id="descripcion" name="descripcion" rows="4" required 
                      placeholder="Describa las responsabilidades y actividades del puesto"></textarea>
        </div>

        <div class="form-group">
            <label for="requisitos">Requisitos *</label>
            <textarea id="requisitos" name="requisitos" rows="4" required 
                      placeholder="Liste los requisitos y cualificaciones necesarias"></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="escuela_id">Escuela Profesional</label>
                <select id="escuela_id" name="escuela_id">
                    <option value="">Todas las escuelas</option>
                    <?php foreach ($escuelas as $escuela): ?>
                        <option value="<?= $escuela['id'] ?>"><?= esc($escuela['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="modalidad">Modalidad *</label>
                <select id="modalidad" name="modalidad" required>
                    <option value="Presencial">Presencial</option>
                    <option value="Remoto">Remoto</option>
                    <option value="Híbrido">Híbrido</option>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="salario_min">Salario Mínimo (S/.)</label>
                <input type="number" id="salario_min" name="salario_min" step="0.01" 
                       placeholder="2500.00">
            </div>

            <div class="form-group">
                <label for="salario_max">Salario Máximo (S/.)</label>
                <input type="number" id="salario_max" name="salario_max" step="0.01" 
                       placeholder="3500.00">
            </div>
        </div>

        <div class="form-group">
            <label for="ubicacion">Ubicación *</label>
            <input type="text" id="ubicacion" name="ubicacion" required 
                   placeholder="Ej: Moquegua, Perú">
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="fecha_inicio">Fecha de Inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio">
            </div>

            <div class="form-group">
                <label for="fecha_cierre">Fecha de Cierre</label>
                <input type="date" id="fecha_cierre" name="fecha_cierre">
            </div>
        </div>

        <div class="form-group">
            <label for="archivo_pdf">Documento PDF (Opcional)</label>
            <input type="file" id="archivo_pdf" name="archivo_pdf" accept=".pdf">
            <small style="color: #666; display: block; margin-top: 5px;">
                Puede adjuntar un PDF con información adicional de la oferta
            </small>
        </div>

        <div class="form-actions">
            <a href="<?= base_url('ofertas') ?>" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-primary">Publicar Oferta</button>
        </div>
    </form>
</div>

<style>
.form-container {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    max-width: 900px;
    margin: 0 auto;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.alert-danger {
    background-color: #fee;
    color: #c33;
    border: 1px solid #fcc;
}
</style>
