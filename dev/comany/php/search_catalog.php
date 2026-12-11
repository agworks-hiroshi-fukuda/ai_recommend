<?php
header('Content-Type: application/json; charset=utf-8');
$pos = strpos($_SERVER['DOCUMENT_ROOT'], "public_html");
$logfile = substr($_SERVER['DOCUMENT_ROOT'], 0, $pos) . "log/" . $_SERVER['HTTP_HOST'] . "/comany/log_" . date('Ymd') . ".log";
if($_SERVER['REQUEST_METHOD'] === "POST"){
  main();
}else{
  $message = date('Y/m/d H:i:s') . " " . "[Alert]POST以外の不正なアクセスがあったため処理を終了しました。"; 
  error_log("\n".$message, 3, $logfile);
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

  $pos = strpos($_SERVER['DOCUMENT_ROOT'], "/public_html");
  $result = $common->load_env(substr($_SERVER['DOCUMENT_ROOT'], 0, $pos) . "/env/" . $_SERVER['HTTP_HOST'] . "/.env");
  if($result === false){
    $message = date('Y/m/d H:i:s') . " " . "[Error]gemini api keyの取得に失敗したため処理を終了しました。"; 
    error_log("\n".$message, 3, $logfile);
    $returnData['status'] = -3;
    exit(json_encode($returnData));
  }

  $csv = "../user/MmQUAhyUJK44KM/comany_2_2/catalog/catalog.csv";
  if(!file_exists($csv)){
    $message = date('Y/m/d H:i:s') . " " . "[Error]catalog.csvが存在しないため処理を終了しました。"; 
    error_log("\n".$message, 3, $logfile);
    $returnData['status'] = -1;
    exit(json_encode($returnData));
  }

  $result = file_get_contents($csv);
  if($result === false){
    $message = date('Y/m/d H:i:s') . " " . "[Error]catalog.csv取得に失敗したため処理を終了しました。"; 
    error_log("\n".$message, 3, $logfile);
    $returnData['status'] = -2;
    exit(json_encode($returnData));
  }
  $csv_data = $result;
  $result = request_to_gemini_api($user_input_keyword, $csv_data);
  if(!is_array($result)){
    $returnData['status'] = -4;
    exit(json_encode($returnData));
  }else{
    $returnData['status'] = 200;
    $returnData['result'] = $result;
    exit(json_encode($returnData));
  }
}

function request_to_gemini_api($_user_input, $_csv_data){
  global $logfile;
  $errorMsg = "";
  $userInput = "";
  $wines = "";
  $sommelier_message = "";
  $description_per_category = "";

  $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent?key=" . $_ENV['GEMINI_API_KEY'];
  $payload = [
      "contents" => [
          [
              "parts" => [
                  ["text" => 
                    "ユーザーの要望に合うレコードをCSVデータのお勧めコメント列から探し、要望に合うレコードを抽出してください。
                    複数行抽出しても構いません。
                    CSVデータの1列目は、お勧めするシミュレータのパラメータ列です。
                    CSVデータの2列目は、サムネイル画像のファイル名列です。
                    CSVデータの3列目は、お勧めコメント列です。
                    ユーザーの要望: " . $_user_input . " CSVデータ：" . $_csv_data
                  ]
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
                  "record" => [
                    "type" => "ARRAY",
                    "items" => [
                      "type" => "OBJECT",
                      "properties" => [
                        "param" => [
                          "type" => "STRING",
                          "description" => "ユーザーの要望にマッチしたレコードの1列目",
                        ],
                        "thumb_name" => [
                          "type" => "STRING",
                          "description" => "ユーザーの要望にマッチしたレコードの2列目",
                        ],
                        "comment" => [
                          "type" => "STRING",
                          "description" => "ユーザーの要望にマッチしたレコードの3列目",
                        ],
                      ],
                    ],
                  ],
                  "message" => [
                      "type" => "STRING",
                      "description" => "ユーザーへの返答・共感コメント"
                  ],
              ],
              "required" => ["record","message"]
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
  if(array_key_exists('error', $result)){
    $error_code = $result['error']['code'];
    $error_message = $result['error']['message'];
    $message = date('Y/m/d H:i:s') . " " . "[Error]code:$error_code $error_message"; 
    error_log("\n".$message, 3, $logfile);
    return false;
  }
  $aiOutput = json_decode($result['candidates'][0]['content']['parts'][0]['text'], true);
  return $aiOutput;
}
?>