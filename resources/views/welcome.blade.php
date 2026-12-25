<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Workshop #HTML - FORM</title>
<link href="https://fonts.googleapis.com/css2?family=Mitr:wght@500&family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; }

  body {
    margin: 0;
    min-height: 100vh;
    display: flex;              /* จัดฟอร์มให้อยู่กลางจอ */
    justify-content: center;
    align-items: center;
    padding: 24px;
    background: #f8b4cc;        /* พื้นหลังสีชมพู */
    color: #3d0a36;             /* ตัวอักษรสีม่วงเข้ม */
    font-family: "Sarabun", sans-serif;
  }

  .card {
    width: 100%;
    max-width: 560px;
    background: #fff5f8;
    border: 3px solid #3d0a36;
    border-radius: 24px;
    padding: 32px;
    box-shadow: 10px 10px 0 #c2185b;
  }

  h1 {
    margin: 0 0 24px;
    text-align: center;
    font-family: "Mitr", sans-serif;
    font-weight: 500;
    font-size: 1.8rem;
  }

  .row {
    display: grid;
    grid-template-columns: 140px 1fr;
    gap: 12px;
    align-items: center;
    margin-bottom: 14px;
  }

  .row > label, .title { font-weight: 600; }

  input[type="text"], input[type="date"], input[type="number"],
  input[type="file"], select, textarea {
    width: 100%;
    padding: 9px 12px;
    font: inherit;
    color: inherit;
    background: #fff;
    border: 2px solid #e58aab;
    border-radius: 10px;
  }

  textarea { resize: vertical; }

  input[type="radio"], input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: #c2185b;
    vertical-align: middle;
  }

  .choices { display: flex; flex-wrap: wrap; gap: 16px; }

  input:focus-visible, select:focus-visible,
  textarea:focus-visible, button:focus-visible {
    outline: 3px solid #c2185b;
    outline-offset: 2px;
  }

  .consent { display: block; margin: 22px 0; }

  .buttons { display: flex; justify-content: space-between; gap: 12px; }

  button {
    min-width: 130px;
    padding: 10px 20px;
    font-family: "Mitr", sans-serif;
    font-size: 1rem;
    border: 2px solid #3d0a36;
    border-radius: 999px;
    cursor: pointer;
  }

  button[type="reset"]  { background: #fff; color: #3d0a36; }
  button[type="submit"] { background: #3d0a36; color: #fff; }
  button:hover { background: #c2185b !important; color: #fff !important; }

  @media (max-width: 480px) {
    .card { padding: 20px; }
    .row { grid-template-columns: 1fr; gap: 4px; }
  }
</style>
</head>
<body>

<main class="card">
  <h1>Workshop #HTML - FORM</h1>

  <form>
    <div class="row">
      <label for="fname">ชื่อ</label>
      <input type="text" id="fname" name="fname" required>
    </div>

    <div class="row">
      <label for="lname">สกุล</label>
      <input type="text" id="lname" name="lname" required>
    </div>

    <div class="row">
      <label for="birthday">วัน/เดือน/ปีเกิด</label>
      <input type="date" id="birthday" name="birthday">
    </div>

    <div class="row">
      <label for="age">อายุ</label>
      <input type="number" id="age" name="age" min="0" max="120">
    </div>

    <div class="row">
      <span class="title">เพศ</span>
      <div class="choices">
        <label><input type="radio" name="gender" value="male"> ชาย</label>
        <label><input type="radio" name="gender" value="female"> หญิง</label>
      </div>
    </div>

    <div class="row">
      <label for="photo">รูป</label>
      <input type="file" id="photo" name="photo" accept="image/*">
    </div>

    <div class="row">
      <label for="address">ที่อยู่</label>
      <textarea id="address" name="address" rows="4"></textarea>
    </div>

    <div class="row">
      <label for="color">สีที่ชอบ</label>
      <select id="color" name="color">
        <option value="red">สีแดง</option>
        <option value="pink">สีชมพู</option>
        <option value="green">สีเขียว</option>
        <option value="blue">สีน้ำเงิน</option>
      </select>
    </div>

    <div class="row">
      <span class="title">แนวเพลงที่ชอบ</span>
      <div class="choices">
        <label><input type="radio" name="music" value="life"> เพื่อชีวิต</label>
        <label><input type="radio" name="music" value="country"> ลูกทุ่ง</label>
        <label><input type="radio" name="music" value="other"> อื่นๆ</label>
      </div>
    </div>

    <label class="consent">
      <input type="checkbox" name="consent" required> ยินยอมให้เก็บข้อมูล
    </label>

    <div class="buttons">
      <button type="reset">Reset</button>
      <button type="submit">Submit</button>
    </div>
  </form>
</main>

</body>
</html>
