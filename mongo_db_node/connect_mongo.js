var MongoClient = require("mongodb").MongoClient;
var connectionString =
  "mongodb+srv://tchen994_db_user:zgxzzqtDwB07yHCw@cluster0.y1tjjey.mongodb.net/";

MongoClient.connect(
  connectionString,
  function (err, account) {
    if (err) {
      console.log("Connection err: " + err);
      return;
    }
    console.log("Connected to MongoDB");
    var dbObj = account.db("library");
    var collection = dbObj.collection("books");
  }, //end callback
); //end connect
