<?php
header('Content-Type: application/json; charset=utf-8');
$logfile = "../../../log/takahata-ai-dev.devsv2.com/log_" . date('Ymd') . ".log";
if($_SERVER['REQUEST_METHOD'] === "POST"){
  main();
}else{
  $message = date('Y/m/d h:i:s') . " " . "[Alert]POST以外の不正なアクセスがあったため処理を終了しました。"; 
  error_log("\n".$message, 3, "../../takahata-ai-dev.devsv2.com/".$logfile);
  exit();
}

function main(){
  global $logfile;
  include('common.php');
  $common = new Common();
  $returnData = [
    'status' => 200,
    'result' => "",
  ];
  $status = 200;

  $get_data = file_get_contents('php://input');
  $ass_front_data = json_decode($get_data, true);
  $user_input_keyword = $ass_front_data['keyword'];
  $user_input_keyword = trim($user_input_keyword);

  $result = $common->load_env('../../../env/takahata-ai-dev.devsv2.com/.env');
  if($result === false){
    $message = date('Y/m/d h:i:s') . " " . "[Error]設定情報取得に失敗したため処理を終了しました。"; 
    error_log("\n".$message, 3, $logfile);
    $returnData['status'] = -2;
    exit(json_encode($returnData));
  }

  $result = call_sommelier($user_input_keyword);
  if(!is_array($result)){
    $returnData['status'] = $result;
    exit(json_encode($returnData));
  }else{
    $returnData['status'] = 200;
    $returnData['result'] = $result;
    exit(json_encode($returnData));
  }
}

function call_sommelier($_user_input){
  global $logfile;
  $errorMsg = "";
  $userInput = "";
  $wines = "";
  $sommelier_message = "";
  $description_per_category = "";
  $userInput = $_user_input ?? '魚介に合う、爽やかな白ワインを教えて';

  $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent?key=" . $_ENV['GEMINI_API_KEY'];
  $payload = [
      "contents" => [
          [
              "parts" => [
                  ["text" => "あなたは高畠ワイナリーのソムリエです。ユーザーの要望からMySQL検索用の条件を名詞を中心に抽出してください。要望: " . $userInput]
              ]
          ]
      ],
      "generationConfig" => [
          "responseMimeType" => "application/json",
          "maxOutputTokens" => 1000,
          "thinkingConfig" => [
              "thinkingLevel" => "LOW"
          ],
          "responseSchema" => [
              "type" => "OBJECT",
              "properties" => [
                  "wineType" => [
                      "type" => "ARRAY",
                      "items" => ["type" => "STRING"],
                      "description" => "ワインの種類（例: 赤, 白, ロゼ, 泡）"
                  ],
                  "taste" => [
                      "type" => "ARRAY",
                      "items" => ["type" => "STRING"],
                      "description" => "ワインの味わい（例: 辛口、甘口、爽やか、ライト、フル、しっかり、樽感）"
                  ],
                  "series" => [
                      "type" => "ARRAY",
                      "items" => ["type" => "STRING"],
                      "description" => "高畠ワイナリーが製造するワインのシリーズ"
                  ],
                  "vintage" => [
                      "type" => "ARRAY",
                      "items" => ["type" => "STRING"],
                      "description" => "高畠ワイナリーが製造するワインのヴィンテージ"
                  ],
                  "contest" => [
                      "type" => "STRING",
                      "description" => "ワインコンクールの受賞歴（コンクール受賞、受賞歴、コンクール）"
                  ],
                  "purchase" => [
                      "type" => "BOOLEAN",
                      "description" => "購入できる商品を要望する場合はtrueを設定する。それ以外の場合はfalseを設定する。"
                  ],
                  "keyword" => [
                      "type" => "STRING",
                      "description" => "味わいや料理の相性、利用シーン関するキーワード"
                  ],
                  "sommelierMessage" => [
                      "type" => "STRING",
                      "description" => "ユーザーへのソムリエとしての返答・共感コメント"
                  ]
              ],
              "required" => ["sommelierMessage"]
          ]
      ]
  ];
  
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
  curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
  $response = curl_exec($ch);
  curl_close($ch);
  
  $result = json_decode($response, true);
  $aiOutput = json_decode($result['candidates'][0]['content']['parts'][0]['text'], true);
  $sommelier_message = $aiOutput['sommelierMessage'];
  $dbHost = $_ENV['DBHOST'];
  $dbName = $_ENV['DBNAME'];
  $dbUser = $_ENV['DBUSER'];
  $dbPass = $_ENV['DBPASS'];
  
  try {
      $dsn='mysql:dbname='.$dbName.';host='.$dbHost.';charset=utf8mb4';
      $user=$dbUser;
      $password=$dbPass;
      $dbh=new PDO($dsn,$user,$password);
      $dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
      $dbh->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
  
      $whereClauses = [];
      $params = [];
  
      if (!empty($aiOutput['wineType'])) {
          $placeholders = array();
          $pattern = "";
          $tmp = array();
          $pattern = implode("|", $aiOutput['wineType']);
          $params[":patten_wineType"] = $pattern;
          array_push($whereClauses, "t_pro.wine_category REGEXP :patten_wineType");
      }
      if (!empty($aiOutput['taste'])) {
          $placeholders = array();
          $pattern = "";
          $tmp = array();
          $pattern = implode("|", $aiOutput['taste']);
          $params[":patten_taste"] = $pattern;
          array_push($whereClauses, "t_pro.taste REGEXP :patten_taste");
      }
      if (!empty($aiOutput['series'])) {
          $placeholders = array();
          $pattern = "";
          $tmp = array();
          $pattern = implode("|", $aiOutput['series']);
          $params[":patten_series"] = $pattern;
          array_push($whereClauses, "t_pro.product_category REGEXP :patten_series");
      }
      if (!empty($aiOutput['vintage'])) {
          $placeholders = array();
          $pattern = "";
          $tmp = array();
          $pattern = implode("|", $aiOutput['vintage']);
          $params[":patten_vintage"] = $pattern;
          array_push($whereClauses, "t_pro.year REGEXP :patten_vintage");
      }
      if (array_key_exists('purchase', $aiOutput) && $aiOutput['purchase'] === true) {
        array_push($whereClauses, "t_pro.release_status != \"未\" AND t_pro.release_status != \"SOLD OUT\" AND t_pro.ec != \"\"");
      }
      if (array_key_exists('contest', $aiOutput) && $aiOutput['contest'] !== "") {
        array_push($whereClauses, "EXISTS ( SELECT 1 FROM t_awards AS t_awa WHERE t_pro.jan_code = t_awa.jan_code )");
      }

      $sql = "SELECT t_pro.jan_code, t_pro.year, t_pro.product_name, t_pro.ec, t_pro.product_category, t_pro.milliliters, t_pro.release_status, m_cat.description FROM t_product AS t_pro LEFT JOIN m_product_category AS m_cat ON t_pro.product_category = m_cat.product_category";
      if (!empty($whereClauses)) {
          $sql .= " WHERE " . implode(" AND ", $whereClauses);
      }
      $stmt = $dbh->prepare($sql);
      $result = $stmt->execute($params);
      $wines = $stmt->fetchAll(PDO::FETCH_ASSOC);
      $tmp['wine_data'] = $wines;
      $tmp['ai_output']['sommelier_message'] = $sommelier_message;
      $tmp['ai_output']['all'] = $aiOutput;
      $tmp['query'] = $sql;
      return $tmp;
  } catch (PDOException $e) {
      $message = date('Y/m/d h:i:s') . " " . "[Error]検索中に例外エラーが発生しました。" . $e->getMessage(); 
      error_log("\n".$message, 3, $logfile);
      $status = -3;
      return $status;
  }
}
?>