<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Productos extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Producto_model');
	}
	public function index($id_cat = null)
	{

		$data['listado'] = $this->Producto_model->traer_productos($id_cat);
		$data['reporte'] = $this->Producto_model->reporte_por_categorias();
		$data['categorias'] = $this->Producto_model->traer_categorias();

		$this->load->view('productos/v_listado', $data);
	}

	public function crear()
	{
		$data['categorias'] = $this->Producto_model->traer_categorias();
		$data['item'] = null; //nuevo
		$this->load->view('productos/v_formulario', $data);
	}

	public function editar($id)
	{
		$data['categorias'] = $this->Producto_model->traer_categorias();
		$data['item'] = $this->Producto_model->traer_uno($id); //con datos
		$this->load->view('productos/v_formulario', $data);
	}

	public function guardar()
	{
		$id = $this->input->post('id_oculto');

		$this->form_validation->set_rules('nombre', 'Nombre del producto', 'required|min_length[3]');
		$this->form_validation->set_rules('precio', 'Precio', 'required|numeric|greater_than[0]');
		$this->form_validation->set_rules('id_categoria', 'Categoría', 'required');
		$this->form_validation->set_rules('stock', 'Stock', 'integer|greater_than_equal_to[0]');


		if ($this->form_validation->run() == FALSE) {
			// Si hay error, regresamos al formulario
			if ($id) {
				$this->editar($id);
			} else {
				$this->crear();
			}
		} else {
			// Si todo está bien, armamos el array de datos
			$datos = array(
				'nombre'       => $this->input->post('nombre'),
				'precio'       => $this->input->post('precio'),
				'id_categoria' => $this->input->post('id_categoria'),
				'stock'        => $this->input->post('stock'),
				'descripcion'  => $this->input->post('descripcion')
			);

			if ($id) {
				$this->Producto_model->editar_producto($id, $datos);
				$this->session->set_flashdata('mensaje', '¡Se actualizó el producto!');
			} else {
				$this->Producto_model->meter_producto($datos);
				$this->session->set_flashdata('mensaje', '¡Producto guardado con éxito!');
			}
			redirect('productos');
		}
	}

	public function borrar($id)
	{
		$this->Producto_model->borrar_producto($id);
		$this->session->set_flashdata('mensaje', 'Producto eliminado (lógicamente)');
		redirect('productos');
	}
}
