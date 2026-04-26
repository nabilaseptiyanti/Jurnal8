<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasar extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('login')) {
            redirect('index.php/auth');
        }
    }

    public function index() {
        $data['pasar'] = $this->db->get('pasar')->result();
        $this->load->view('pasar_view', $data);
    }

    public function simpan() {
        $config['upload_path'] = './upload/';
        $config['allowed_types'] = 'jpg|png|jpeg';

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto')) {
            $file = $this->upload->data();
            $foto = $file['file_name'];
        } else {
            $foto = '';
        }

        $data = [
            'nama_pasar' => $this->input->post('nama_pasar'),
            'alamat' => $this->input->post('alamat'),
            'foto' => $foto
        ];

        $this->db->insert('pasar', $data);
        redirect('index.php/pasar');
    }

    public function hapus($id) {
        $this->db->delete('pasar', ['id' => $id]);
        redirect('index.php/pasar');
    }
    public function edit($id) {
    $data['pasar'] = $this->db->get_where('pasar', ['id' => $id])->row();
    $this->load->view('pasar_edit', $data);
}

public function update() {
    $id = $this->input->post('id');

    $config['upload_path'] = './upload/';
    $config['allowed_types'] = 'jpg|png|jpeg';

    $this->load->library('upload', $config);

    if ($this->upload->do_upload('foto')) {
        $file = $this->upload->data();
        $foto = $file['file_name'];

        $data = [
            'nama_pasar' => $this->input->post('nama_pasar'),
            'alamat' => $this->input->post('alamat'),
            'foto' => $foto
        ];
    } else {
        $data = [
            'nama_pasar' => $this->input->post('nama_pasar'),
            'alamat' => $this->input->post('alamat')
        ];
    }

    $this->db->where('id', $id);
    $this->db->update('pasar', $data);

    redirect('index.php/pasar');
}
}