# G. Gitの基本操作

下記のコマンドライン操作をgitを用いて実施し、その手順を記してください
- G1. 作業用のディレクトリを作成し、
mkdir git_tutorial 
- G2. その中にGitリポジトリを作成してください
cd git_tutorial
git init
- G3. 作業用ディレクトリ内にREADME.mdというファイル(内容は任意のテキスト)を作成してください
echo "test message" > README.md
- G4. リポジトリインデックスにREADME.mdを加え
git add .
- G5. 変更をリポジトリに反映してください(コメントは任意のテキスト)
git commit -m "README.mdを追加"
- G6. この状態のログを表示してください
git log
- G7. ファイルREADME.mdをrmコマンド(git rmではない)で削除して、
rm READM.md
- G8. lsでファイルがなくなっていることを確認
ls
- G9. リポジトリから、削除したファイルを復元してください
git restore README>md