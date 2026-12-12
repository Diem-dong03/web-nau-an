-- Bếp Nhà | SQLite 3 | UTF-8
PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;
CREATE TABLE recipes(id INTEGER PRIMARY KEY AUTOINCREMENT,owner INTEGER REFERENCES users,title TEXT,category TEXT,minutes INTEGER,servings INTEGER,ingredients TEXT,steps TEXT,image TEXT,source TEXT);
INSERT INTO "recipes" VALUES(1,NULL,'Đậu hũ Tứ Xuyên','Món mặn',25,2,'300 g đậu hũ non
100 g thịt heo xay
1 lòng đỏ trứng muối chín
1 thìa canh tương ớt đậu
2 tép tỏi, 1 lát gừng
1 thìa dầu, 100 ml nước','Cắt đậu thành khối 2 cm, chần nước nóng rồi để ráo.
Phi gừng tỏi băm với dầu. Xào thịt chín kỹ, thêm tương và lòng đỏ nghiền.
Thêm nước và đậu, đun nhỏ lửa 6 phút. Lắc nhẹ chảo để đậu thấm sốt.','img/221.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/meat_dish/麻婆豆腐');
INSERT INTO "recipes" VALUES(2,NULL,'Mì soba trộn rau củ','Mì & cơm',15,1,'100 g mì soba
½ quả dưa leo
½ củ cà rốt
1 thìa canh sa tế','Rửa rau củ rồi thái sợi nhỏ.
Luộc mì theo hướng dẫn trên gói, xả nước lạnh và để ráo.
Trộn mì với sa tế, thêm dưa leo và cà rốt, dùng ngay.','img/295.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/staple/酱拌荞麦面');
INSERT INTO "recipes" VALUES(3,NULL,'Cà tím nướng tỏi ớt','Rau củ',35,2,'2 quả cà tím
4 tép tỏi, 1 quả ớt
1 thìa canh nước tương
2 thìa dầu ăn
¼ thìa cà phê bột cumin','Làm nóng lò ở 200°C. Rửa cà, lau khô, châm vỏ và phết dầu.
Nướng 20 phút. Trộn tỏi ớt băm với nước tương, dầu và cumin.
Xẻ dọc cà, khía nhẹ thịt, rưới sốt rồi nướng tiếp 8 phút cho mềm.','img/331.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/vegetable_dish/烤茄子');
INSERT INTO "recipes" VALUES(4,NULL,'Rau muống xào tỏi','Rau củ',10,2,'250 g rau muống
4 tép tỏi
1 thìa canh dầu ăn
1 thìa cà phê nước tương
1 nhúm muối','Nhặt rau, rửa sạch, để ráo và cắt khúc. Đập dập tỏi.
Phi thơm tỏi trong dầu nóng, cho cọng rau vào đảo trước 1 phút.
Thêm lá, muối và nước tương. Xào lửa lớn 2 phút rồi gắp ra đĩa.','img/343.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/vegetable_dish/蒜蓉空心菜');
INSERT INTO "recipes" VALUES(5,NULL,'Canh sườn non hầm bắp','Món canh',55,4,'500 g sườn heo
1 trái bắp ngọt
1 củ cà rốt
3 lát gừng, 2 nhánh hành
1,5 lít nước
1 thìa cà phê muối','Chần sườn 3 phút, bỏ nước chần. Cắt bắp khoanh, cà rốt miếng vừa ăn.
Đun sườn với nước mới và gừng. Hớt bọt, hạ nhỏ lửa hầm 25 phút.
Thêm bắp và cà rốt, nấu 20 phút đến khi sườn mềm. Nêm muối và rắc hành.','img/237.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/soup/玉米排骨汤');
INSERT INTO "recipes" VALUES(6,NULL,'Bò xào cần tây cay','Món mặn',20,3,'400 g thăn bò
200 g cần tây
2 quả ớt, 2 tép tỏi
1 thìa canh nước tương
2 thìa dầu ăn
Vài nhánh ngò rí','Thái bò mỏng ngang thớ, ướp với nước tương 10 phút. Cắt cần tây thành khúc.
Làm nóng dầu, đảo nhanh thịt bò rồi trút ra.
Phi tỏi ớt, xào cần tây 2 phút. Cho thịt vào đảo tới khi chín và thêm ngò.','img/103.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/meat_dish/小炒黄牛肉');
INSERT INTO "recipes" VALUES(7,NULL,'Cơm gà teriyaki giòn','Mì & cơm',40,2,'300 g thịt đùi gà lọc xương
2 bát cơm
35 ml nước tương
20 g đường
10 ml giấm trắng
6 bánh quy mặn','Trộn nước tương, đường và giấm. Ướp gà trong tủ lạnh 15 phút.
Nghiền nhỏ bánh quy, lăn gà qua vụn bánh cho phủ đều.
Nướng trong nồi chiên ở 180°C khoảng 20 phút, lật giữa chừng. Khi tâm thịt đạt 74°C, thái lát và dùng với cơm.','img/279.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/staple/空气炸锅照烧鸡饭');
INSERT INTO "recipes" VALUES(8,NULL,'Tôm rim gừng hành','Hải sản',20,2,'10 con tôm sú
50 g hành lá
20 g gừng
30 ml rượu nấu ăn
10 g đường phèn
½ thìa cà phê muối
2 thìa canh dầu ăn','Cắt râu tôm, rút chỉ lưng và thấm khô. Thái gừng sợi, hành cắt khúc.
Phi hành gừng với dầu nóng, cho tôm vào áp chảo mỗi mặt 1 phút.
Thêm rượu, muối, đường và 3 thìa nước. Rim 3–5 phút đến khi thịt tôm đục, chín đều và sốt sánh lại.','img/2.jpg','https://github.com/Anduin2017/HowToCook/tree/master/dishes/aquatic/油焖大虾');
CREATE TABLE saved(uid INTEGER REFERENCES users,rid INTEGER REFERENCES recipes ON DELETE CASCADE, PRIMARY KEY(uid,rid));
CREATE TABLE users(id INTEGER PRIMARY KEY,name TEXT,email TEXT UNIQUE,password TEXT);
DELETE FROM "sqlite_sequence";
INSERT INTO "sqlite_sequence" VALUES('recipes',8);
COMMIT;
PRAGMA user_version=1;
PRAGMA foreign_keys=ON;
