<?php

class ClassManagementController extends Controller
{
    private function allowed(): bool
    {
        if (Gate::allows('manage_classes') && in_array($_SESSION['role_name'] ?? '', ['manager','super_admin'], true)) return true;
        (new ErrorController())->accessDeniedError403();
        return false;
    }

    private function token(): string
    {
        return $_SESSION['class_management_csrf'] ??= bin2hex(random_bytes(32));
    }

    private function checkToken(): bool
    {
        if (is_string($_POST['csrf'] ?? null) && hash_equals($this->token(), $_POST['csrf'])) return true;
        http_response_code(403);
        echo 'Invalid form token. Reload the page and try again.';
        return false;
    }

    private function id(array $input): ?int
    {
        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        return $id === false ? null : $id;
    }

    public function index(): void
    {
        if (!$this->allowed()) return;
        $search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,120) : '';
        $status = in_array($_GET['status'] ?? '', ['ACTIVE','INACTIVE'], true) ? $_GET['status'] : '';
        $flash = $_SESSION['class_management_flash'] ?? null;
        unset($_SESSION['class_management_flash']);
        $this->render('class_pt_module/classes/index','staff-layout', ['classes'=>(new FitnessClass())->all($search,$status),'pageTitle'=>'Classes','search'=>$search,'status'=>$status,'flash'=>$flash,'csrf'=>$this->token()]);
    }

    public function create(): void
    {
        if (!$this->allowed()) return;
        $class = ['name'=>'','description'=>'','category'=>'Flexibility','difficulty'=>'All Levels','capacity'=>25,'duration'=>60];
        if (array_key_exists('id',$_GET)) {
            $id = $this->id($_GET);
            $class = $id ? (new FitnessClass())->find($id) : null;
            if (!$class) { (new ErrorController())->pageNotFoundError404(); return; }
        }
        $this->form($class);
    }

    private function form(array $class, ?string $error = null): void
    {
        $this->render('class_pt_module/classes/create','staff-layout', ['class'=>$class,'error'=>$error,'csrf'=>$this->token(),'pageTitle'=>isset($class['id'])?'Edit Class':'Add New Class']);
    }

    public function save(): void
    {
        if (!$this->allowed() || !$this->checkToken()) return;
        $id = $this->id($_POST);
        if (isset($_POST['id']) && $_POST['id'] !== '' && $id === null) { http_response_code(400); echo 'Invalid class ID.'; return; }
        $model = new FitnessClass();
        $existing = $id ? $model->find($id) : null;
        if ($id && !$existing) { (new ErrorController())->pageNotFoundError404(); return; }
        try {
            $data = ClassDefinitionService::validate($_POST);
            $image = ClassDefinitionService::upload($_FILES['photo'] ?? []);
            $id = $model->save($id,$data,$image);
            $_SESSION['class_management_flash'] = 'Class saved successfully.';
            $this->redirect('/portal/classes');
        } catch (InvalidArgumentException $e) {
            http_response_code(422);
            $data = [];
            foreach (['name','description','category','difficulty','capacity','duration'] as $key) $data[$key] = is_string($_POST[$key] ?? null) ? mb_substr($_POST[$key],0,4000) : '';
            $this->form($data + ($existing ?? []),$e->getMessage());
        }
    }

    public function status(): void
    {
        if (!$this->allowed() || !$this->checkToken()) return;
        $id = $this->id($_POST);
        $status = $_POST['status'] ?? '';
        if (!$id || !in_array($status,['ACTIVE','INACTIVE'],true)) { http_response_code(400); echo 'Invalid class or status.'; return; }
        try {
            (new FitnessClass())->setStatus($id,$status);
            $_SESSION['class_management_flash'] = 'Class status updated.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['class_management_flash'] = $e->getMessage();
        }
        $this->redirect('/portal/classes');
    }

    public function show(): void
    {
        if (!$this->allowed()) return;
        $id = $this->id($_GET);
        $model = new FitnessClass();
        $class = $id ? $model->find($id) : null;
        if (!$class) { (new ErrorController())->pageNotFoundError404(); return; }
        $this->render('class_pt_module/classes/show','staff-layout',['class'=>$class,'sessions'=>$model->upcoming($id),'pageTitle'=>$class['name']]);
    }

    public function image(): void
    {
        if (!$this->allowed()) return;
        $id = $this->id($_GET);
        $image = $id ? (new FitnessClass())->image($id) : null;
        if (!$image || !in_array($image['image_mime'], ['image/jpeg','image/png','image/webp'], true)) { http_response_code(404); return; }
        header('Content-Type: '.$image['image_mime']);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-cache');
        echo $image['image_data'];
    }

    // Stage 2 deliberately disables fake scheduling actions until validation and leave handling exist.
    public function sessionsPending(): void
    {
        if (!$this->allowed()) return;
        $_SESSION['class_management_flash'] = 'Class session scheduling is not enabled yet.';
        $this->redirect('/portal/classes');
    }
}
