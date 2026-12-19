<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Generate Restaurant Chain</title>
    </head>

    <body>
        <form action="download.php" method="post">
            <div>
                <label for="chainEmployeeCount">従業員の数を選んでください</label><br>
                <input type="number" id="chainEmployeeCount" name="chainEmployeeCount" min="1" max="100" required>
            </div>

            <div>
                <label for="minSalary">給料の下限を入力してください</label><br>
                <input type="number" id="minSalary" name="minSalary" min="200000" required>
            </div>

            <div>
                <label for="maxSalary">給料の上限を入力してください</label><br>
                <input type="number" id="maxSalary" name="maxSalary" max="400000" required>
            </div>

            <div>
                <label for="locationCount">店舗の数を入力してください</label><br>
                <input type="number" id="locationCount" name="locationCount" min="1" max="20" required>
            </div>

            <div>
                <label for="minZipCode">郵便番号の下限</label><br>
                <input type="number" id="minZipCode" name="minZipCode" min="0" max="99999" required>
            </div>

            <div>
                <label for="maxZipCode">郵便番号の上限</label><br>
                <input type="number" id="maxZipCode" name="maxZipCode" min="0" max="99999" required>
            </div>

            <div>
                <label for="format">ダウンロードするフォーマットを選択してください</label><br>
                <select name="format" id="format">
                    <option value="html">HTML</option>
                    <option value="json">JSON</option>
                    <option value="txt">TXT</option>
                    <option value="markdown">Markdown</option>
                </select>
            </div>

            <button type="submit">Download</button>
        </form>
    </body>
</html>