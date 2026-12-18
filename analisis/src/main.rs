use axum::{routing::post, Json, Router};
use serde::{Deserialize, Serialize};
use std::collections::BTreeMap;

#[derive(Deserialize)]
struct Perawat { id: u64, jenjang: String, kompetensi: String, masa_ok: bool, syarat_ok: bool }

#[derive(Serialize)]
struct Hasil { jenjang: BTreeMap<String, u32>, kompetensi: BTreeMap<String, u32>, layak: Vec<u64>, lengkapi: u32, tunggu: u32 }

async fn analisis(Json(data): Json<Vec<Perawat>>) -> Json<Hasil> {
    let mut h = Hasil { jenjang: BTreeMap::new(), kompetensi: BTreeMap::new(), layak: vec![], lengkapi: 0, tunggu: 0 };
    for p in data {
        if p.jenjang != "PK V" {
            if !p.masa_ok { h.tunggu += 1; }
            else if p.syarat_ok { h.layak.push(p.id); }
            else { h.lengkapi += 1; }
        }
        *h.jenjang.entry(p.jenjang).or_default() += 1;
        *h.kompetensi.entry(p.kompetensi).or_default() += 1;
    }
    Json(h)
}

#[tokio::main]
async fn main() {
    let app = Router::new().route("/analisis", post(analisis));
    let listener = tokio::net::TcpListener::bind("127.0.0.1:8081").await.expect("port 8081 terpakai");
    axum::serve(listener, app).await.expect("server berhenti");
}
