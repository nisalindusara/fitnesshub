<?php
require __DIR__.'/../../app/services/class_pt_module/ClassDefinitionService.php';
$valid = ['name'=>' Yoga ','description'=>'Sample','category'=>'Flexibility','difficulty'=>'All Levels','capacity'=>'25','duration'=>'60'];
$result=ClassDefinitionService::validate($valid);
if ($result['name']!=='Yoga' || $result['capacity']!==25 || $result['duration']!==60) throw new RuntimeException('Valid input was not normalized.');
foreach (['name'=>'','category'=>'Invalid','difficulty'=>'Unknown','capacity'=>'0','duration'=>'-1'] as $key=>$value) {
    try { ClassDefinitionService::validate(array_replace($valid,[$key=>$value])); }
    catch (InvalidArgumentException $e) { continue; }
    throw new RuntimeException("Invalid $key was accepted.");
}
foreach ([str_repeat('a',121), str_repeat('ය',121)] as $longName) {
    try { ClassDefinitionService::validate(array_replace($valid,['name'=>$longName])); }
    catch (InvalidArgumentException $e) { continue; }
    throw new RuntimeException('Oversized name accepted.');
}
if (ClassDefinitionService::upload([])!==null) throw new RuntimeException('Optional upload failed.');
echo "Class definition validation passed.\n";
