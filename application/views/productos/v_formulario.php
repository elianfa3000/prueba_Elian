<!DOCTYPE html>
<html>

<head>
	<title>Formulario de Producto</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

	<h2><?php echo ($item) ? 'Editar Producto' : 'Nuevo Producto'; ?></h2>
	<div style="color: red;">
		<?php echo validation_errors(); ?>
	</div>

	<form class="container mt-4" action="<?php echo site_url('productos/guardar'); ?>" method="post">

		<input type="hidden" name="id_oculto" value="<?php echo ($item) ? $item->id : ''; ?>">

		<p>
			<label>Nombre:</label><br>
			<input type="text" name="nombre" value="<?php echo set_value('nombre', @$item->nombre); ?>" required>
		</p>

		<p>
			<label>Precio:</label><br>
			<input type="number" name="precio" step="0.01" value="<?php echo set_value('precio', @$item->precio); ?>"
				required>
		</p>

		<p>
			<label>Categoría:</label><br>
			<select name="id_categoria" required>
				<option value="">-- Seleccione --</option>
				<?php foreach ($categorias as $c): ?>
					<option value="<?php echo $c->id; ?>"
						<?php echo set_select('id_categoria', $c->id, (@$item->id_categoria == $c->id)); ?>>
						<?php echo $c->nombre; ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>

		<p>
			<label>Stock (Opcional):</label><br>
			<input type="number" name="stock" value="<?php echo set_value('stock', @$item->stock); ?>">
		</p>



		<p>
			<label>Descripción:</label><br>
			<textarea name="descripcion"><?php echo set_value('descripcion', @$item->descripcion); ?></textarea>
		</p>

		<button type="submit" class="btn btn-primary">Guardar Producto</button>
		<a class="btn btn-secondary" href="<?php echo site_url('productos'); ?>">Cancelar</a>

	</form>

</body>

</html>