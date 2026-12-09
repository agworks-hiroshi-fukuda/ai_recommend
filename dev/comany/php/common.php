<?php
class Common{
  public function load_env($filePath) {
    if (!file_exists($filePath)) {
        return false;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
      // コメント行（#）をスキップ
      $line = trim($line);
      if (strpos($line, '#') === 0) {
          continue;
      }

      // 「KEY=VALUE」の形式に分割
      if (strpos($line, '=') !== false) {
          list($name, $value) = explode('=', $line, 2);
          $name = trim($name);
          $value = trim($value);

          // 前後のクォーテーション（" または '）があれば削除
          $value = trim($value, '"\'');
          if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
              $_ENV[$name] = $value;
          }
      }
    }
    return true;
}
}
?>