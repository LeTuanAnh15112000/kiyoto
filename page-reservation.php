<?php get_header(); ?>
<div class="p_reservation">
  <?php include('parts/modules-p-mainvisual.php');?>
  
  <!-- content start -->
  <div id="content"> 
    <!-- reservation_info -->
    <section id="reservation_info">
      <div class="inner">
        <h3 class="reservation_info_txt js_effect">宿泊のご予約は、下記のフォームへ必要事項をご入力ください。<br>
          人数やご予算に応じた宿泊プランをご案内いたします。</h3>
        <div class="reservation_form js_effect">
          <form id="form_reservation">
            <div class="form_reservation_group">
              <div class="form_reservation_block">
                <div class="form_reservation_date is_calendar">
                  <label class="txt" for="date">ご宿泊日</label>
                  <br>
                  <input type="text" id="date" class="input_custom date-input" name="date" placeholder="日付を選択" autocomplete="off">
                  <label class="icon" for="date"><i></i></label>
                </div>
                <div class="reservation_accommodation">
                  <h4 class="accommodation_ttl txt">ご宿泊内容</h4>
                  <div class="accommodation_group">
                    <div class="accommodation_block">
                      <select class="input_custom fs2"  name="hidSELECTHAKSU">
                        <option value="1" selected="">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                      </select>
                      <span>泊</span> </div>
                    <div class="accommodation_block">
                      <select class="input_custom fs2" name="hidROOM">
                        <option value="1" selected="">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                      </select>
                      <span>室</span> </div>
                    <div class="accommodation_check checkbox">
                      <input type="checkbox" id="schedule" name="schedule" value="1">
                      <label for="schedule">日程未定</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form_reservation_block">
                <div class="form_reservation_number">
                  <h4 class="number_ttl txt">ご宿泊人数（1部屋の人数を入力）</h4>
                  <div class="number_group">
                    <div class="number_block"> <span>大人</span>
                      <select class="input_custom fs2"  name="hidSELECTadult">
                        <option value="1">1</option>
                        <option value="2" selected>2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                      </select>
                      <span>名</span> </div>
                    <div class="number_block">
                      <div class="number_check checkbox">
                        <input type="checkbox" id="chkpsn" name="chkpsn" value="1">
                        <label for="chkpsn">人数未定</label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form_reservation_price">
                  <h4 class="price_ttl txt">ご予算（1室もしくは1人あたり）</h4>
                  <div class="price_group">
                    <div class="price_group_block">
                      <select class="input_custom edit fs1"  name="minPrice">
                        <option value="0" selected class="u_option">下限なし</option>
                        <option value="5000">\5,000</option>
                        <option value="6000">\6,000</option>
                        <option value="7000">\7,000</option>
                        <option value="8000">\8,000</option>
                        <option value="9000">\9,000</option>
                        <option value="10000">\10,000</option>
                        <option value="15000">\15,000</option>
                        <option value="20000">\20,000</option>
                        <option value="25000">\25,000</option>
                        <option value="30000">\30,000</option>
                        <option value="35000">\35,000</option>
                        <option value="40000">\40,000</option>
                        <option value="45000">\45,000</option>
                        <option value="50000">\50,000</option>
                      </select>
                      <span class="to">～</span>
                      <select class="input_custom edit fs1"  name="maxPrice">
                        <option value="8000">\8,000</option>
                        <option value="10000">\10,000</option>
                        <option value="11000">\11,000</option>
                        <option value="12000">\12,000</option>
                        <option value="13000">\13,000</option>
                        <option value="14000">\14,000</option>
                        <option value="15000">\15,000</option>
                        <option value="20000">\20,000</option>
                        <option value="25000">\25,000</option>
                        <option value="30000">\30,000</option>
                        <option value="35000">\35,000</option>
                        <option value="40000">\40,000</option>
                        <option value="50000">\50,000</option>
                        <option value="60000">\60,000</option>
                        <option value="70000">\70,000</option>
                        <option value="80000">\80,000</option>
                        <option value="90000">\90,000</option>
                        <option value="100000">\100,000</option>
                        <option value="110000">\110,000</option>
                        <option value="120000">\120,000</option>
                        <option value="130000">\130,000</option>
                        <option value="140000">\140,000</option>
                        <option value="150000">\150,000</option>
                        <option value="9999999" selected="">上限なし</option>
                      </select>
                    </div>
                    <span class="text">まで</span> </div>
                </div>
              </div>
              <div class="form_reservation_block check">
                <div class="form_reservation_check">
                  <label class="checkbox" for="show_plan">
                    <input type="radio" name="hiddispunit" value="" id="show_plan" checked>
                    <span class="checkmark"></span> <span class="check_txt">宿泊プランを表示</span> </label>
                </div>
                <div class="form_reservation_check">
                  <label class="checkbox" for="show_room">
                    <input type="radio" name="hiddispunit" value="room" id="show_room">
                    <span class="checkmark"></span> <span class="check_txt">お部屋タイプを表示</span> </label>
                </div>
                <div class="form_reservation_check">
                  <label class="checkbox" for="show_calendar">
                    <input type="radio" name="hiddispunit" value="calendar" id="show_calendar">
                    <span class="checkmark"></span> <span class="check_txt">空室カレンダーを表示</span> </label>
                </div>
              </div>
            </div>
            <p class="btn_primary center"><a class="is-submit" target="_blank"  rel="noopener noreferrer">検索</a></p>
          </form>
        </div>
        <ul class="reservation_connect js_effect">
          <li class="reservation_connect_item">
            <h4 class="reservation_connect_tlt">プラン一覧から予約</h4>
            <p class="btn_primary"><a href="https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&mode=seek&clrmode=true&reffrom=" target="_blank" rel="noopener noreferrer">プラン一覧</a></p>
          </li>
          <li class="reservation_connect_item">
            <h4 class="reservation_connect_tlt">空室カレンダーから予約</h4>
            <p class="btn_primary"><a href="https://asp.hotel-story.ne.jp/ver3d/ASPY0000calendaronly.asp?cod1=81370&cod2=001&lnk=on" target="_blank" rel="noopener noreferrer">空室カレンダー</a></p>
          </li>
          <li class="reservation_connect_item">
            <h4 class="reservation_connect_tlt">ご予約内容の確認・変更</h4>
            <p class="btn_primary"><a href="https://asp.hotel-story.ne.jp/ver3d/ASPY0300.asp?cod1=81370&cod2=" target="_blank" rel="noopener noreferrer">ご予約の確認・変更</a></p>
          </li>
          <li class="reservation_connect_item tel">
            <h4 class="reservation_connect_tlt">お電話からの予約</h4>
            <p class="reservation_connect_tel">電話 <a href="tel:0470305030">0470-30-5030</a></p>
          </li>
        </ul>
      </div>
    </section>
  </div>
  <!-- content end --> 
</div>
<?php get_footer(); ?>