<?php
// $pos = strpos($_SERVER['DOCUMENT_ROOT'], "public_html");
// $logfile = substr($_SERVER['DOCUMENT_ROOT'], 0, $pos) . "log/" . $_SERVER['HTTP_HOST'] . "/comany/log_" . date('Ymd') . ".log";
// $message = date('Y/m/d h:i:s') . " " . "アクセスがありました。"; 
// error_log("\n".$message, 3, $logfile);
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width">
<meta property="og:title" content="コマニー">
<meta property="og:type" content="website">
<meta property="og:url" content="http://www.takahata-winery.jp/">
<meta property="og:image" content="http://www.takahata-winery.jp/img/common/ogp_img_list_product.jpg">
<meta property="og:description" content="">
<meta name="description" content="">
<meta name="keywords" content="コマニー">
<title>AIレコメンド｜コマニー</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&amp;family=Shippori+Mincho+B1:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&amp;display=swap" rel="stylesheet">
<link href="./css/common_catalog.css?<?php echo date("ymdHi"); ?>" rel="stylesheet">
<link href="./css/ai-recommend_catalog.css?<?php echo date("ymdHi"); ?>" rel="stylesheet">
<script src="./js/jquery-3.7.1.min.js"></script>
<script src="./js/common.js?<?php echo date("ymdHi"); ?>"></script>
<style>
  .template{
    display: none;
  }
</style>
</head>
<body>
	<div id="wrap">
    <header>
      <div class="inner">
      <p><a href="/">高畠ワイナリー</a></p>
      <div class="naviArea">
        <div id="gNavi">
        <ul>
          <li><a href="https://www.takahata-winery.jp/about-winery/">ABOUT</a></li>
          <li><a href="https://www.takahata-winery.jp/facility/">WINERY</a></li>
          <li><a href="https://www.takahata-winery.jp/lineup/">WINES</a></li>
          <li><a href="https://www.takahata-winery.jp/news/">NEWS</a></li>
          <li><a href="https://takahata-winery-club.com/" target="_blank">ONLINE SHOP</a></li>
        </ul>
        </div>
      </div>
      <div id="menuBtn"><span></span><h2>MENU</h2></div>
      <div id="menu">
        <div class="inner">
        <ul class="list">
          <li><span>ABOUT</span>
          <ul>
            <li><a href="https://www.takahata-winery.jp/vision/">ビジョン・使命</a></li>
            <li><a href="https://www.takahata-winery.jp/about-winery/">ワイナリーについて</a></li>
            <li><a href="https://www.takahata-winery.jp/vineyard/">ヴィンヤードについて</a></li>
            <li><a href="https://www.takahata-winery.jp/wine-making//">醸造について</a></li>
          </ul>
          </li>
          <li><span>WINERY</span>
          <ul>
            <li><a href="https://www.takahata-winery.jp/facility/">ワイナリーのご案内</a></li>
            <li class="access"><a href="https://www.takahata-winery.jp/facility/#access">アクセス</a></li>
          </ul>
          </li>
          <li><span>WINES</span>
          <ul>
            <li><a href="https://www.takahata-winery.jp/lineup/">ラインナップ</a></li>
            <li><a href="https://www.takahata-winery.jp/lineup/haut-vigne/">ドメーヌタカハタオーヴィーニュ</a></li>
            <li><a href="https://www.takahata-winery.jp/list_product.php">ワインデータベース</a></li>
            <li><a href="https://www.takahata-winery.jp/list_award.php">受賞歴</a></li>
          </ul>
          </li>
          <li><span>NEWS</span>
          <ul>
            <li><a href="https://www.takahata-winery.jp/news/information/">お知らせ</a></li>
            <li><a href="https://www.takahata-winery.jp/news/event/">イベント</a></li>
            <li><a href="https://www.takahata-winery.jp/news/pickup/">ピックアップ</a></li>
            <li><a href="https://www.takahata-winery.jp/news/qu.html/">空Qu ONLINE</a></li>
          </ul>
          </li>
          <li><span>CONTACT</span>
          <ul>
            <li><a href="https://www.takahata-winery.jp/contact/">お問い合わせ</a></li>
            <li><a href="https://www.takahata-winery.jp/contactus/company.html/">会社概要</a></li>
          </ul>
          </li>
          <li><span>ONLINE SHOP</span>
          <ul>
            <li><a href="https://takahata-winery-club.com/" target="_blank">オンラインショップ</a></li>
          </ul>
          </li>
        </ul>
        </div>
        <div class="movie-bnr">
          <img class="modal-movie-btn" src="/img/common/bnr_movie.jpg?2608271609" alt="MOVIE 動画で見る高畠ワイナリー">
        </div>
      </div>
      </div>
    </header>
    <div id="container">
      <div class="mainTtl">
        <p>AI レコメンド</p>
        <h1>コマニー</h1>
      </div>
      <section>
        <h1 class="ttl">XisFrameを探そう</h1>
        <div class="search">
        <div class="img"><img src="img/wine-database/img-sommelier.png" alt=""></div>
        <h2>コマニー AIレコメンド</h2>
        <p>XisFrameについて<br class="spOnly">自由にご相談ください。</p>
        <div id="search-cover">
          <div class="box" id="searchText">
            <form action="" method="post">
              <input type="text" name="keyword" id="keyword" placeholder="">
              <button type="button" id="enterBtn">送信</button>
            </form>
          </div>
          <p class="note">※入力された内容は、サービス向上およびマーケティング分析のために保存・活用されます。<br>※お名前・電話番号・住所などの個人情報は入力しないでください。</p>
        </div>
        <div id="result_box">
          <div class="result template">
            <div class="result_ttl">
              <div class="row">
                <h3>入力コメント</h3>
                <p class="user_input"></p>
              </div>
              <div class="row">
                <h3><span><img src="img/wine-database/img-sommelier.png" alt="">コメント</span></h3>
                <p class="message"></p>
              </div>
            </div>
            <ul>
              <li>
                <img class="thumb" src="" alt="">
                <div class="txt">
                  <p class="comment"></p>
                  <a class="simulator_url" href=""></a>
                </div>
              </li>
            </ul>
          </div>
          <div id="loader"><p>検索中<span class="dot"><span></span><span></span><span></span></span></p></div>
        </div>
      </section>
    </div>
  </div>
<script>
  function setCoverHeight() {
    const height = $('header').outerHeight() + $('#search-cover').outerHeight();
    document.documentElement.style.setProperty('--total-height', `${height}px`);
  }
  $(window).on('load resize', setCoverHeight);
  $('#keyword').on('keydown', function(e) {
    if (e.key === 'Enter') {
      if (e.isComposing || e.originalEvent.keyCode === 229) {
        return;
      }
      e.preventDefault();
      $('#enterBtn').click();
    }
  });
  $('#enterBtn').click(async function(){
    $('#result_box').fadeIn(300).css('display','flex');
    $('#loader').fadeIn(300);
    const box = $('#result_box');
    if ($(window).width() <= 750) {
      box.animate({
        scrollTop: box.scrollTop() + $('#loader').offset().top - box.offset().top - 20
      }, 500);
    } else {
      box.animate({
        scrollTop: box.scrollTop() + $('#loader').offset().top - box.offset().top - 40
      }, 500);
    }
    const headerHeight = $('header').outerHeight();
    $('html, body').animate({
      scrollTop: $('#result_box').offset().top - headerHeight
    }, 500);
    const user_input = $('#keyword').val();
    $('#keyword').val("");
    const result = await get_recommend(user_input);
    $('#loader').fadeOut(0);
  });
  function get_recommend(_user_input){
    return new Promise((resolve, reject) => {
      $.ajax({
        type: "POST",
        url: "./php/search_catalog.php",
        data: JSON.stringify({'keyword':_user_input}),
        dataType: 'json',
        contentType: "application/json; charset=utf-8",
        beforeSend: function (xhr, settings) {}
      })
      .done(function (data, textStatus, jqXHR) {
        console.log(data);
        if(data === undefined || Object.hasOwn(data, "status") === false || data.status !== 200){
          const clone = $('#result_box > .template').clone();
          $(clone).removeClass('template');
          $(clone).find('.user_input').text(_user_input);
          $(clone).find('.message').text("申し訳ありません。検索に失敗しました。");
          $(clone).find('ul').remove();
          $('#result_box #loader').before(clone);
          resolve(-1);
        }else{
          const clone = $('#result_box > .template').clone();
          $(clone).removeClass('template');
          $(clone).find('.user_input').text(_user_input);
          $(clone).find('.message').text(data.result.message);
          const date = <?php echo date("YmdHi")?>;
          const uid = "MmQUAhyUJK44KM";
          data['result']['record'].forEach(value => {
            const thumb_name = value.thumb_name;
            const comment = value.comment;
            const simulator_url = `https://v2.3d-simulator.com/?uid=${uid}&${value.param}`;
            const li_clone = $(clone).find('ul').find('li').eq(0).clone();
            const img_path = `./user/${uid}/comany_2_2/catalog/${thumb_name}?${date}`;
            $(li_clone).find('.thumb').attr('src', img_path);
            $(li_clone).find('.comment').text(comment);
            $(li_clone).find('.simulator_url').attr('href', simulator_url);
            $(li_clone).find('.simulator_url').text("シミュレータはこちら");
            $(clone).find('ul').append(li_clone);
          });
          $(clone).find('ul').find('li').eq(0).remove();
          $('#result_box #loader').before(clone);
          resolve(true);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown) {
        console.log(jqXHR);
        const clone = $('#result_box > .template').clone();
        $(clone).removeClass('template');
        $(clone).find('.user_input').text(_user_input);
        $(clone).find('.message').text("申し訳ありません。検索に失敗しました。");
        $(clone).find('ul').remove();
        $('#result_box #loader').before(clone);
        resolve(-1);
      });
    });
  }
  $(window).on('resize load', function(){
    let vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
  });
</script>

</body>
</html>