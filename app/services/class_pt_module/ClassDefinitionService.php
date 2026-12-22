<?php

class ClassDefinitionService
{
    public const LEVELS = ['All Levels','Beginner','Intermediate','Advanced'];
    public const CATEGORIES = ['High Intensity','Strength','Cardio','Flexibility','Other'];

    public static function validate(array $input): array
    {
        $data = [];
        foreach (['name','description','category','difficulty','capacity','duration'] as $key) {
            $data[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
        }
        if (!preg_match('/\A.{1,120}\z/us', $data['name'])) throw new InvalidArgumentException('Enter a class name of 1–120 characters.');
        if (!preg_match('/\A.{0,4000}\z/us', $data['description'])) throw new InvalidArgumentException('Description must not exceed 4,000 characters.');
        if (!in_array($data['category'], self::CATEGORIES, true)) throw new InvalidArgumentException('Select a valid category.');
        if (!in_array($data['difficulty'], self::LEVELS, true)) throw new InvalidArgumentException('Select a valid difficulty.');
        foreach (['capacity'=>1000,'duration'=>720] as $key=>$max) {
            $value = filter_var($data[$key], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>$max]]);
            if ($value === false) throw new InvalidArgumentException(ucfirst($key) . " must be a whole number from 1 to $max.");
            $data[$key] = $value;
        }
        return $data;
    }

    public static function upload(array $file): ?array
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) return null;
        if ($error !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) throw new InvalidArgumentException('Photo upload failed. Please try again.');
        $path = $file['tmp_name'];
        $size = filesize($path);
        if ($size === false || $size < 1 || $size > 5*1024*1024) throw new InvalidArgumentException('Photo must be no larger than 5 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $info = @getimagesize($path);
        if (!in_array($mime,['image/jpeg','image/png','image/webp'],true) || !$info || $info['mime'] !== $mime || $info[0] > 6000 || $info[1] > 6000) throw new InvalidArgumentException('Choose a valid JPEG, PNG or WebP image, at most 6000 pixels per side.');
        $bytes = file_get_contents($path);
        if ($bytes === false) throw new InvalidArgumentException('Could not read uploaded photo.');
        return ['mime'=>$mime,'data'=>$bytes];
    }
}
