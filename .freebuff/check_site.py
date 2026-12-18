src = open("app/data/site.php").read()
keys = ["d-plate","d-power","d-card","d-display","d-tag","d-stick"]
for k in keys:
    idx = src.find(k + "' => [")
    tail = src[idx:idx+800]
    print(k, "shop_url:", "shop_url" in tail)
