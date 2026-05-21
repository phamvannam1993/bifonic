
function convertSpell(e) {
   let a = ej.find(a => a.id === e);
   return a ? {
       id: a.id,
       image: a.image
   } : {
       id: -1,
       image: "replace-with-default-spell.png"
   }
}

let ej = [{
    id: 1,
    name: "Thanh Tẩy",
    desc: "Loại bỏ mọi khống chế (trừ \xe1p chế v\xe0 tr\xean kh\xf4ng) v\xe0 b\xf9a hại từ ph\xe9p bổ trợ t\xe1c dụng l\xean tướng bạn v\xe0 giảm thời gian t\xe1c dụng của c\xe1c khống chế trong 3 gi\xe2y tới đi 65%.",
    image: "SummonerBoost.png"
 }, {
    id: 3,
    name: "Kiệt Sức",
    desc: "L\xe0m kiệt sức tướng địch, giảm Tốc Độ Di Chuyển của ch\xfang đi 30% v\xe0 s\xe1t thương g\xe2y ra đi 35% trong 3 gi\xe2y.",
    image: "SummonerExhaust.png"
 }, {
    id: 4,
    name: "Tốc Biến",
    desc: "Dịch chuyển tướng của bạn đi một khoảng c\xe1ch nhỏ hướng đến vị tr\xed con trỏ.",
    image: "SummonerFlash.png"
 }, {
    id: 6,
    name: "Tốc H\xe0nh",
    desc: "Trong 10 gi\xe2y, tướng của bạn sẽ c\xf3 khả năng đi xuy\xean mục ti\xeau v\xe0 nhận 24 - 48% Tốc độ Di chuyển (dựa tr\xean cấp độ của tướng). Thời gian hiệu lực của Tốc H\xe0nh k\xe9o d\xe0i khi tham gia hạ gục.",
    image: "SummonerHaste.png"
 }, {
    id: 7,
    name: "Hồi M\xe1u",
    desc: "Hồi 80-318 M\xe1u (dựa tr\xean cấp tướng) v\xe0 cho 30% Tốc Độ Di Chuyển trong 1 gi\xe2y cho bản th\xe2n v\xe0 đồng minh mục ti\xeau. Lượng m\xe1u được hồi bị giảm nửa đối với c\xe1c đơn vị vừa được hồi m\xe1u bởi Ph\xe9p Bổ Trợ n\xe0y.",
    image: "SummonerHeal.png"
 }, {
    id: 11,
    name: "Trừng Phạt",
    desc: "G\xe2y 600-1200 s\xe1t thương chuẩn l\xean qu\xe1i hoặc l\xednh chỉ định.",
    image: "SummonerSmite.png"
 }, {
    id: 12,
    name: "Dịch Chuyển",
    desc: "Sau khi vận sức trong 4 gi\xe2y, tướng của bạn sẽ được dịch chuyển đến c\xf4ng tr\xecnh đồng minh chỉ định. Chuyển th\xe0nh Dịch Chuyển Tự Do ở ph\xfat 14, cho ph\xe9p bạn dịch chuyển đến c\xf4ng tr\xecnh, mắt hoặc l\xednh đồng minh.",
    image: "SummonerTeleport.png"
 }, {
    id: 13,
    name: "Minh Mẫn",
    desc: "Hồi 50% Năng lượng tối đa của bản th\xe2n. Đồng đội cũng được hồi 25% Năng lượng tối đa của họ.",
    image: "SummonerMana.png"
 }, {
    id: 14,
    name: "Thi\xeau Đốt",
    desc: "Thi\xeau đốt tướng địch, g\xe2y 70-410 s\xe1t thương chuẩn (t\xf9y cấp độ) trong 5 gi\xe2y, cho tầm nh\xecn v\xe0 giảm hiệu quả hồi m\xe1u l\xean mục ti\xeau trong thời gian t\xe1c dụng.",
    image: "SummonerDot.png"
 }, {
    id: 21,
    name: "L\xe1 Chắn",
    desc: "Tạo 105-411 l\xe1 chắn cho tướng trong 2 gi\xe2y.",
    image: "SummonerBarrier.png"
 }, {
    id: 30,
    name: "Hộ Gi\xe1!",
    desc: "Dịch chuyển nhanh đến b\xean cạnh Vua Poro.",
    image: "SummonerPoroRecall.png"
 }, {
    id: 31,
    name: "N\xe9m Poro",
    desc: "N\xe9m Poro v\xe0o kẻ địch. Nếu tr\xfang, bạn c\xf3 thể dịch chuyển nhanh đến nạn nh\xe2n.",
    image: "SummonerPoroThrow.png"
 }, {
    id: 32,
    name: "Đ\xe1nh Dấu",
    desc: "N\xe9m một quả b\xf3ng tuyết theo một đường thẳng v\xe0o đối phương. Nếu n\xf3 tr\xfang một kẻ địch, ch\xfang bị đ\xe1nh dấu, cho tầm nh\xecn chuẩn, v\xe0 bạn c\xf3 thể tức tốc bay đến mục ti\xeau bị đ\xe1nh dấu.",
    image: "SummonerSnowball.png"
 }, {
    id: 39,
    name: "Đ\xe1nh Dấu",
    desc: "N\xe9m một quả b\xf3ng tuyết theo một đường thẳng v\xe0o đối phương. Nếu n\xf3 tr\xfang một kẻ địch, ch\xfang bị đ\xe1nh dấu, cho tầm nh\xecn chuẩn, v\xe0 bạn c\xf3 thể tức tốc bay đến mục ti\xeau bị đ\xe1nh dấu.",
    image: "SummonerSnowURFSnowball_Mark.png"
 }, {
    id: 54,
    name: "Chỗ trống",
    desc: "Vị tr\xed n\xe0y sẽ được thay thế bằng một chi\xeau cuối được chọn khi trận đấu bắt đầu. C\xf3 30 gi\xe2y để bạn lựa chọn chi\xeau cuối cho m\xecnh. Sẵn s\xe0ng nh\xe9!",
    image: "Summoner_UltBookPlaceholder.png"
 }, {
    id: 55,
    name: "Đ\xf2n Đ\xe1nh Trừng Phạt",
    desc: "Vị tr\xed n\xe0y sẽ được thay bằng một chi\xeau cuối bổ trợ v\xe0 bạn sẽ nhận được Đ\xf2n Đ\xe1nh Trừng Phạt. Bạn c\xf3 30 gi\xe2y để chọn một chi\xeau cuối. Sẵn s\xe0ng nha!",
    image: "Summoner_UltBookSmitePlaceholder.png"
 }];