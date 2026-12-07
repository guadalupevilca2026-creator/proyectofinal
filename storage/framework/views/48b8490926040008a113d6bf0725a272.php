


<?php $__env->startSection('title', 'Nueva venta'); ?>
<?php $__env->startSection('section', 'VENTAS'); ?>
<?php $__env->startSection('heading', 'Registrar venta'); ?>

<?php $__env->startSection('content'); ?>

<form method="POST" action="<?php echo e(route('ventas.store')); ?>" class="form-card" id="sale-form">
    <?php echo csrf_field(); ?>

    <div class="form-grid">
        <div class="field wide">
            <label>Cliente *</label>
            <select name="cliente_id" required>
                <option value="">Selecciona un cliente</option>
                <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if(old('cliente_id') == $c->id): echo 'selected'; endif; ?>>
                        <?php echo e($c->nombre); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <div class="section-head sale-head">
        <div>
            <h3>Detalle de productos</h3>
            <p>Agrega los artículos y sus cantidades.</p>
        </div>
        <button type="button" class="btn light" id="add-item">
            <i class="bi bi-plus-lg"></i> Agregar producto
        </button>
    </div>

    <div id="items">
        <div class="sale-line">
            <select name="items[0][producto_id]" class="product-select" required>
                <option value="">Selecciona producto</option>
                <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id); ?>"
                        data-price="<?php echo e($p->precio); ?>"
                        data-stock="<?php echo e($p->stock); ?>">
                        <?php echo e($p->nombre); ?> · S/ <?php echo e(number_format((float)$p->precio, 2)); ?>

                        (Stock: <?php echo e($p->stock); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <input type="number" name="items[0][cantidad]" min="1" value="1" class="qty" required>
            <span class="line-total">S/ 0.00</span>

            <button type="button" class="icon-btn remove-line" title="Quitar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="sale-total">
        <span>Total de la venta</span>
        <strong id="grand-total">S/ 0.00</strong>
    </div>

    <div class="form-actions">
        <a class="btn light" href="<?php echo e(route('ventas.index')); ?>">Cancelar</a>
        <button class="btn primary">
            <i class="bi bi-check2-circle"></i> Confirmar venta
        </button>
    </div>
</form>

<script>
    // Obtener productos desde Laravel
    const rawProducts = <?php echo json_encode($productos, 15, 512) ?>;

    const products = rawProducts.map(p => ({
        id: p.id,
        name: p.nombre,
        price: Number(p.precio),
        stock: Number(p.stock)
    }));

    let count = 1;

    const items = document.getElementById('items');

    // Actualizar subtotales y total
    function update() {
        let total = 0;

        items.querySelectorAll('.sale-line').forEach(line => {
            const sel = line.querySelector('select');
            const qty = line.querySelector('.qty');

            const p = products.find(x => x.id == sel.value);
            const n = Math.max(0, Number(qty.value || 0));
            const v = p ? p.price * n : 0;

            line.querySelector('.line-total').textContent = 'S/ ' + v.toFixed(2);

            if (p && n > p.stock) {
                qty.setCustomValidity('Stock máximo: ' + p.stock);
            } else {
                qty.setCustomValidity('');
            }

            total += v;
        });

        document.getElementById('grand-total').textContent =
            'S/ ' + total.toFixed(2);
    }

    // Crear opciones de productos
    function options() {
        return '<option value="">Selecciona producto</option>' +
            products.map(p =>
                `<option value="${p.id}">${p.name} · S/ ${p.price.toFixed(2)} (Stock: ${p.stock})</option>`
            ).join('');
    }

    // Agregar producto
    document.getElementById('add-item').addEventListener('click', () => {
        const row = document.createElement('div');

        row.className = 'sale-line';

        row.innerHTML = `
            <select name="items[${count}][producto_id]" class="product-select" required>
                ${options()}
            </select>

            <input type="number" name="items[${count}][cantidad]"
                min="1" value="1" class="qty" required>

            <span class="line-total">S/ 0.00</span>

            <button type="button" class="icon-btn remove-line">
                <i class="bi bi-x-lg"></i>
            </button>
        `;

        items.append(row);
        count++;
    });

    // Actualizar al cambiar productos o cantidades
    items.addEventListener('input', update);
    items.addEventListener('change', update);

    // Eliminar una línea de producto
    items.addEventListener('click', e => {
        if (e.target.closest('.remove-line')) {
            if (items.querySelectorAll('.sale-line').length > 1) {
                e.target.closest('.sale-line').remove();
            }

            update();
        }
    });

    // Validar formulario antes de guardar
    document.getElementById('sale-form').addEventListener('submit', e => {
        update();

        if (!e.target.checkValidity()) {
            e.preventDefault();
            e.target.reportValidity();
        }
    });

    update();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\ventas-promax\ventas_promax\resources\views/ventas/create.blade.php ENDPATH**/ ?>