<!DOCTYPE html>
<html>

<head>
	<title>Mis Productos</title>
</head>

<body>




	<h1>Gestión de Productos</h1>


	<?php if ($this->session->flashdata('mensaje')): ?>
		<p style="color: blue; font-weight: bold;">
			<?php echo $this->session->flashdata('mensaje'); ?>
		</p>
	<?php endif; ?>

	<a href="<?php echo site_url('productos/crear'); ?>">+ Agregar Nuevo Producto</a>
	<br><br>

	<form action="" method="get">
		<label>Filtrar por categoría:</label>
		<select onchange="window.location.href='<?php echo site_url('productos/index/'); ?>' + this.value">
			<option value="">Todas</option>
			<?php foreach ($categorias as $cat): ?>
				<option value="<?php echo $cat->id; ?>"><?php echo $cat->nombre; ?></option>
			<?php endforeach; ?>
		</select>
	</form>
	<br>

	<table border="1" cellpadding="5">
		<thead>
			<tr>
				<th>Nombre</th>
				<th>Categoría</th>
				<th>Precio</th>
				<th>Stock</th>
				<th>Acciones</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($listado as $p): ?>
				<tr>
					<td><?php echo $p->nombre; ?></td>
					<td><?php echo $p->nombre_cat; ?></td>
					<td><?php echo $p->precio; ?></td>
					<td><?php echo $p->stock; ?></td>
					<td>
						<a href="<?php echo site_url('productos/editar/' . $p->id); ?>">Editar</a> |
						<a href="<?php echo site_url('productos/borrar/' . $p->id); ?>"
							onclick="return confirm('¿Seguro?')">Eliminar</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<hr>
	<h2>Reporte de Stock por Categoría (Módulo 4)</h2>
	<table border="1" cellpadding="7">
		<thead>
			<tr>
				<th>Categoría</th>
				<th>Total Productos</th>
				<th>Stock Total</th>
				<th>Precio Promedio</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($reporte as $r): ?>
				<tr>
					<td><?php echo $r->categoria; ?></td>
					<td><?php echo $r->total_productos; ?></td>
					<td><?php echo $r->total_stock; ?></td>
					<td>$<?php echo $r->precio_promedio; ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

</body>

</html>