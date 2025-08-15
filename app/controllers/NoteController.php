<?php

require_once __DIR__ . "/../models/Note.php";

class NoteController {
    public function __construct(private Note $note) {}

    public function index() {
        $notes = $this->note->all();
        require __DIR__ . "/../views/notes/list.php";
    }

    public function create() {
        
        $note = ["id" => null, "title" => "", "content" => ""];
        require __DIR__ . "/../views/notes/form.php";
    }

    public function store() {
        $title   = trim($_POST["title"] ?? "");
        $content = trim($_POST["content"] ?? "");

        if ($title === "" || $content === "") {
            $error = "Título y contenido son obligatorios.";
            $note = ["id" => null, "title" => $title, "content" => $content];
            require __DIR__ . "/../views/notes/form.php";
            return;
        }
        $this->note->create($title, $content);
        header("Location: index.php?action=index&msg=created");
    }

    public function edit() {
        $id = (int)($_GET["id"] ?? 0);
        $note = $this->note->find($id);
        if (!$note) { http_response_code(404); echo "Nota no encontrada"; return; }
        require __DIR__ . "/../views/notes/form.php";
    }

    public function update() {
        $id      = (int)($_POST["id"] ?? 0);
        $title   = trim($_POST["title"] ?? "");
        $content = trim($_POST["content"] ?? "");

        if ($title === "" || $content === "") {
            $error = "Título y contenido son obligatorios.";
            $note = ["id" => $id, "title" => $title, "content" => $content];
            require __DIR__ . "/../views/notes/form.php";
            return;
        }
        $this->note->update($id, $title, $content);
        header("Location: index.php?action=index&msg=updated");
    }

    public function destroy() {
        $id = (int)($_GET["id"] ?? 0);
        $this->note->delete($id);
        header("Location: index.php?action=index&msg=deleted");
    }
}
