<?php
class Producto_model extends CI_Model
{

	public function traer_categorias()
	{
		$query = $this->db->get_where('categorias', array('activo' => 1));
		return $query->result();
	}

	public function traer_productos($id_categoria = null)
	{
		$this->db->select('productos.*, categorias.nombre as nombre_cat');
		$this->db->from('productos');
		$this->db->join('categorias', 'categorias.id = productos.id_categoria');
		$this->db->where('productos.activo', 1);

		// filtrar por categoria
		if ($id_categoria != null) {
			$this->db->where('productos.id_categoria', $id_categoria);
		}

		$res = $this->db->get();
		return $res->result();
	}



	public function traer_uno($id)
	{
		$this->db->where('id', $id);
		$res = $this->db->get('productos');
		return $res->row();
	}

	public function meter_producto($datos)
	{
		return $this->db->insert('productos', $datos);
	}

	public function editar_producto($id, $datos)
	{
		$this->db->where('id', $id);
		return $this->db->update('productos', $datos);
	}

	public function borrar_producto($id)
	{
		$this->db->where('id', $id);
		$datos = array('activo' => 0);

		return $this->db->update('productos', $datos);
	}


	public function reporte_por_categorias()
	{
		$this->db->select('categorias.nombre as categoria');
		$this->db->select('COUNT(productos.id) as total_productos');
		$this->db->select('SUM(productos.stock) as total_stock');
		$this->db->select('ROUND(AVG(productos.precio), 2) as precio_promedio');

		$this->db->from('categorias');
		$this->db->join('productos', 'productos.id_categoria = categorias.id');
		$this->db->where('productos.activo', 1);
		$this->db->group_by('categorias.id');



		$this->db->having('total_productos > 0');
		$this->db->order_by('total_productos', 'DESC');

		$resultado = $this->db->get();
		return $resultado->result();
	}
}
