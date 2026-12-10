-- Kategorie mediów i przypisanie znanych grafik jadłospisów.
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS media_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    system_key VARCHAR(16) DEFAULT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS media_assignments (
    image_id INT PRIMARY KEY,
    category_id INT NOT NULL,
    KEY media_by_category (category_id, image_id),
    FOREIGN KEY (image_id) REFERENCES images (id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES media_categories (id) ON DELETE CASCADE
) ENGINE=InnoDB;

START TRANSACTION;
INSERT IGNORE INTO media_categories (name, system_key) VALUES
    ('Jadłospisy', 'meals'), ('Archiwalne jadłospisy', 'meal-archive');

INSERT IGNORE INTO media_assignments (image_id, category_id)
SELECT i.id, c.id
FROM images i
JOIN pages p ON p.id = i.id_gallery AND p.url = 'biblioteka-mediow'
JOIN media_categories c ON c.system_key = CASE WHEN i.name = 'import/images/newsy/fbf67fc95c7ef6d25481faa13ad420b6.webp' THEN 'meals' ELSE 'meal-archive' END
WHERE i.name IN (
    'import/images/newsy/fbf67fc95c7ef6d25481faa13ad420b6.webp',
    'import/images/newsy/02136ee3f875becb560fe8ee7b9e5a55.webp',
    'import/images/newsy/032d2fa876d695e79a35abb5802864bd.webp',
    'import/images/newsy/04468b5230cec0819fbc67267e44aa95.webp',
    'import/images/newsy/0a085428ec887abda5ff9de9161e40fe.webp',
    'import/images/newsy/0aec4efe18fe341e8812188ef845655e.webp',
    'import/images/newsy/0bc5e5d371bccf961dc24b95a4797d7a.webp',
    'import/images/newsy/0c208ae19c59d075503f8b817d3fd40f.webp',
    'import/images/newsy/0f3490a434a4eeace0024e9cfa17a85a.webp',
    'import/images/newsy/100f20682619c821ed147fd048557f95.webp',
    'import/images/newsy/1149ecb9a3f548e1ebe31dc29b38edb8.webp',
    'import/images/newsy/1409e5d65ba4e443208ce6115cecccfd.webp',
    'import/images/newsy/1488e294fdb03dbcbbce07b00788976a.webp',
    'import/images/newsy/17cdc8bb5717a83c08b77130caec5e3e.webp',
    'import/images/newsy/19d17f329a0df2585cca349187e1d7af.webp',
    'import/images/newsy/1bd9df546c3d1eb0e9e933004ce04136.webp',
    'import/images/newsy/1c65d58c223f592fc0e9f9c578a579ed.webp',
    'import/images/newsy/1ebfc6ae1ee66187ac318762dc99b368.webp',
    'import/images/newsy/20d5d100863312fa97d95825c99ffe1f.webp',
    'import/images/newsy/213d76aeab9b7545c0967d52e6c29332.webp',
    'import/images/newsy/2271be304ac76de2da1a073f9684e748.webp',
    'import/images/newsy/2d32257b802510de5372f548b03d78cb.webp',
    'import/images/newsy/2d51a0a2e09f863f142b670275639aff.webp',
    'import/images/newsy/2f47362bad3828a98664724b11208673.webp',
    'import/images/newsy/3012fb85277d560862e8522e42c3a646.webp',
    'import/images/newsy/31f66d31a16a5265cfc407ea8d486358.webp',
    'import/images/newsy/328e922bf8e4006725af39bee2247d7e.webp',
    'import/images/newsy/32eb6f749ed80826435eabcb402178df.webp',
    'import/images/newsy/368e44ccf2aad628a8d12eae428cbdf1.webp',
    'import/images/newsy/372c70652d8ce4d5f1bae0037ae7d285.webp',
    'import/images/newsy/38ef78c373bb7189aa172b79e1721081.webp',
    'import/images/newsy/3a072046b1f64823ab4c18500cc5fc33.webp',
    'import/images/newsy/3c9d93fafa32cde4ad04e65d9d45174f.webp',
    'import/images/newsy/3db95127b1fcc26c70ea1d2c27c5e26b.webp',
    'import/images/newsy/471c1bd459253873980f2737b7a42640.webp',
    'import/images/newsy/4b11970260a80c42c7704f822ac55b6c.webp',
    'import/images/newsy/5161690445561d61f1ea0b975eaa7954.webp',
    'import/images/newsy/52b5561af6d046a6207b61074aa2ec59.webp',
    'import/images/newsy/551f1c1534f07232da417586d79a9875.webp',
    'import/images/newsy/59d85f87ea7d6e5b39881f9c176c3a22.webp',
    'import/images/newsy/5cd03e8ceae10ac0f9e3b0e825b54e1b.webp',
    'import/images/newsy/5e147bea4ea915ab0b423ecae85e027a.webp',
    'import/images/newsy/6157f2ab51b6cede7f13710ff6102b72.webp',
    'import/images/newsy/67305e8c5080684de4ddb14526136ac2.webp',
    'import/images/newsy/6841a77c596d39eb78f14445362b235e.webp',
    'import/images/newsy/68d1548f67a28181f6b66998b11dec0a.webp',
    'import/images/newsy/6f1d27f5f8a1b50517f425a86cc6a8c7.webp',
    'import/images/newsy/7054331ba59ba2d2c8bd3157ed059a84.webp',
    'import/images/newsy/7360e5804c774cd70fbc158cef1beb48.webp',
    'import/images/newsy/73d9af80c24af61b9d26be890dc7ca73.webp',
    'import/images/newsy/77d010650c648ed871e7f0e07c37f61a.webp',
    'import/images/newsy/78dc509cd208ba082333b9bf9c656d0c.webp',
    'import/images/newsy/79d7ed0881f8688ecab4698791dedc10.webp',
    'import/images/newsy/86840091ec2efc1ced802c85b61007ea.webp',
    'import/images/newsy/8bf342677cc1cff998acac090d799255.webp',
    'import/images/newsy/91eb375339cbe7303d327301ef1c0290.webp',
    'import/images/newsy/951c6e212a83b08f389ea31d2a8f65f8.webp',
    'import/images/newsy/95b1b7a45f1fb1159909db52ab75309d.webp',
    'import/images/newsy/95e83cba8b69774c15538bf40ffc1224.webp',
    'import/images/newsy/987a0e43c8a273636281a82db4486815.webp',
    'import/images/newsy/9b2e6cc18808f3b279c828c2eca0775e.webp',
    'import/images/newsy/9b7f143cb9f90715141a1842fb5db0a1.webp',
    'import/images/newsy/9cd1548a2dd1856977bc8aee223662e0.webp',
    'import/images/newsy/a09e09b046752d46bbd79225ffec7037.webp',
    'import/images/newsy/a39f031d516f8bb8d21dfa498f25e1f7.webp',
    'import/images/newsy/a9564946d67dd5cf3943ccf2f60dbb4a.webp',
    'import/images/newsy/a9bfa5c50072c396b44b7edb02b248cf.webp',
    'import/images/newsy/aa000b0a8e88c91a068296ae5b294e0f.webp',
    'import/images/newsy/ac3556b68ae7bf35aee7f28e6071a7dc.webp',
    'import/images/newsy/af92fcf62f2bf2957cbe3d00db00c6f5.webp',
    'import/images/newsy/b156c38e380cb76eb15ead2c300a56c6.webp',
    'import/images/newsy/b19966cac87b85fbdfaeb1035fa425b4.webp',
    'import/images/newsy/b3ded01ed24709ba97bd44b8a9c4a463.webp',
    'import/images/newsy/b549275ced0e70d2b19e66117da15b04.webp',
    'import/images/newsy/b77da8f28127eaa1f24dae6405929421.webp',
    'import/images/newsy/b8fd103f9111be1ec5fefd8c995163d1.webp',
    'import/images/newsy/bd28c193b4739838c387bb1b4db7f4cf.webp',
    'import/images/newsy/c1e415f83faaa96356ff5ade239f4597.webp',
    'import/images/newsy/c5b51a2921614225c6c58890e965f028.webp',
    'import/images/newsy/c9a122041941d37db7ba7a891cf31ac6.webp',
    'import/images/newsy/c9e236f72f02dc52e09d44a117205ca6.webp',
    'import/images/newsy/cc25d846234f8a29d5af9edbe08714f8.webp',
    'import/images/newsy/d4f974a5f16733a7c4e521774c8f6b4d.webp',
    'import/images/newsy/d72d88bd2fe3c898fd6991dad31493e9.webp',
    'import/images/newsy/d8f043e7e79e74569dea49931a19baea.webp',
    'import/images/newsy/db61e38a0eff2d75fa446617e030d556.webp',
    'import/images/newsy/df58876893dd0ff5a32b5e6e7f561fa6.webp',
    'import/images/newsy/e4302541628b871fc0a4a25edc243447.webp',
    'import/images/newsy/e48ec506cc17e8389bd9184b08ae53d4.webp',
    'import/images/newsy/e7649342397dadb2d466d38470b51e4a.webp',
    'import/images/newsy/f00a6e1133768a1984b17b4615c5697e.webp',
    'import/images/newsy/f067d57a61ee29878f733835aee42072.webp',
    'import/images/newsy/f187524ebc0a4957ee16db9e2596b2ca.webp',
    'import/images/newsy/f28fb0d12688e1d7140f98fbe9eaf119.webp',
    'import/images/newsy/f5bdb7a30db80a07a1d689f82e4f4919.webp',
    'import/images/newsy/f665032d99b56cccd0a15f594bc0f093.webp',
    'import/images/newsy/f67c963b9d4a6f86b75ed3a049984a19.webp',
    'import/images/newsy/f79e3c53fc6efa75ca4d8816fb2b1c37.webp',
    'import/images/newsy/fd3ec9f75de73ad7f379de60304c846d.webp',
    'import/uzupelnienie/d521dd6f541180db0de0c202.webp'
)
AND NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'migration_20261210_media_categories');

INSERT IGNORE INTO settings (setting_key, value) VALUES ('migration_20261210_media_categories', '1');
COMMIT;
