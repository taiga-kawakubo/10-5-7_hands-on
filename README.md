# testing-app-practice

## 概要
COACHTECH 教材 Tutorial 10-5「テスト ハンズオン演習」で作成した成果物です。
FeatureテストとUnitテストの実装。


## 使用技術
- PHP 8.x
- Laravel 10.x
- PHPUnit（テスト）
- Eloquent / Factory

## 学んだこと
- RefreshDatabaseトレイトを使用して、テストごとにデータベースをリセットする
- Featureテストは機能の関係についてのテスト、Unitテストは単体の機能のテスト。

## 動作確認
以下のコマンドを実行
```
sail artisan test --filter UserTest
```


