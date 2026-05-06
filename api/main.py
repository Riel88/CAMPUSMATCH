import pickle
import numpy as np
import pandas as pd
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from sklearn.metrics.pairwise import cosine_similarity

app = FastAPI(title="API Rekomendasi Jurusan MBTI")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

# ─── DESKRIPSI & ALASAN ───────────────────────────────────────────────────────
deskripsi_jurusan = {
    'Administrasi': 'Mempelajari pengelolaan organisasi, tata kelola dokumen, dan sistem perkantoran secara efisien.',
    'Akuntansi': 'Mempelajari pencatatan, pelaporan, dan analisis keuangan untuk individu maupun organisasi.',
    'Arsitektur': 'Mempelajari perancangan bangunan dan ruang yang memadukan estetika, fungsi, dan teknologi.',
    'Bisnis': 'Mempelajari strategi, operasional, dan pengembangan usaha di berbagai sektor industri.',
    'Desain Interior': 'Mempelajari perancangan ruang interior yang fungsional, estetis, dan nyaman untuk penggunanya.',
    'Fisika': 'Mempelajari hukum-hukum alam, energi, materi, dan fenomena fisika dari skala mikro hingga makro.',
    'Hukum': 'Mempelajari sistem peraturan, perundang-undangan, dan keadilan dalam kehidupan bermasyarakat.',
    'Keperawatan': 'Mempelajari ilmu kesehatan dan praktik perawatan pasien secara holistik dan profesional.',
    'Komunikasi': 'Mempelajari teori dan praktik penyampaian pesan secara efektif melalui berbagai media.',
    'Konseling': 'Mempelajari teknik pendampingan dan bantuan psikologis untuk individu yang membutuhkan dukungan.',
    'Manajemen': 'Mempelajari perencanaan, pengorganisasian, dan pengendalian sumber daya dalam organisasi.',
    'Marketing': 'Mempelajari strategi pemasaran, perilaku konsumen, dan pengembangan brand produk atau jasa.',
    'Matematika': 'Mempelajari logika, pola, struktur, dan pembuktian yang menjadi fondasi ilmu pengetahuan.',
    'Musik': 'Mempelajari teori musik, komposisi, dan praktik memainkan instrumen secara profesional.',
    'Olahraga': 'Mempelajari ilmu keolahragaan, kesehatan fisik, dan pengembangan prestasi atletik.',
    'Pendidikan': 'Mempelajari teori dan praktik pengajaran untuk membentuk generasi penerus yang berkualitas.',
    'Psikologi': 'Mempelajari perilaku manusia, proses mental, dan faktor-faktor yang mempengaruhi kesehatan jiwa.',
    'Sastra': 'Mempelajari karya sastra, linguistik, dan budaya dari berbagai bahasa dan peradaban.',
    'Seni Rupa': 'Mempelajari ekspresi visual melalui lukisan, patung, ilustrasi, dan berbagai media seni.',
    'Teknik Elektro': 'Mempelajari sistem kelistrikan, elektronika, dan teknologi energi untuk berbagai aplikasi.',
    'Teknik Industri': 'Mempelajari optimasi sistem produksi, manajemen operasi, dan efisiensi proses industri.',
    'Teknik Informatika': 'Mempelajari pemrograman, algoritma, dan pengembangan sistem perangkat lunak berbasis teknologi.',
    'Teknik Mesin': 'Mempelajari perancangan, analisis, dan manufaktur sistem mekanik dan termal.',
}

alasan_mbti = {
    'INTJ': {'Teknik Informatika': 'INTJ dikenal sebagai pemikir strategis dan analitis — cocok untuk membangun sistem yang kompleks.', 'Matematika': 'Pola pikir logis dan independen INTJ sangat sesuai dengan pembuktian dan abstraksi matematika.', 'Arsitektur': 'Visi jangka panjang dan perfeksionisme INTJ cocok untuk merancang bangunan yang detail dan sistematis.'},
    'INTP': {'Matematika': 'INTP sangat menikmati eksplorasi teori dan pola abstrak yang menjadi inti matematika.', 'Fisika': 'Rasa ingin tahu mendalam INTP mendorong mereka untuk memahami hukum fundamental alam semesta.', 'Teknik Informatika': 'Kemampuan problem-solving dan logika INTP sangat dibutuhkan dalam dunia programming.'},
    'ENTJ': {'Manajemen': 'Jiwa kepemimpinan dan orientasi hasil ENTJ sangat cocok untuk mengelola tim dan organisasi.', 'Bisnis': 'ENTJ adalah pemimpin alami yang mampu melihat peluang dan mengeksekusi strategi bisnis.', 'Hukum': 'Kemampuan argumentasi dan ketegasan ENTJ sangat efektif dalam dunia hukum.'},
    'ENTP': {'Bisnis': 'Kreativitas dan kemampuan ENTP melihat peluang menjadikan mereka entrepreneur yang inovatif.', 'Marketing': 'ENTP pandai membaca tren dan mengkomunikasikan ide — kunci sukses di dunia marketing.', 'Komunikasi': 'Kemampuan debat dan berpikir cepat ENTP sangat berguna dalam dunia komunikasi.'},
    'INFJ': {'Psikologi': 'Empati mendalam dan kemampuan membaca orang lain menjadikan INFJ psikolog yang luar biasa.', 'Konseling': 'INFJ memiliki kepekaan unik terhadap perasaan orang lain — kekuatan utama seorang konselor.', 'Pendidikan': 'Visi INFJ untuk memberi dampak positif sangat selaras dengan misi mulia dunia pendidikan.'},
    'INFP': {'Sastra': 'Kreativitas dan kedalaman emosi INFP sangat cocok untuk mengeksplorasi dunia sastra dan tulisan.', 'Psikologi': 'Kepekaan INFP terhadap perasaan manusia menjadi modal besar dalam memahami perilaku manusia.', 'Seni Rupa': 'INFP mengekspresikan dunia batin mereka dengan indah melalui karya seni visual.'},
    'ENFJ': {'Pendidikan': 'ENFJ adalah pemimpin yang peduli dan inspiratif — kualitas terbaik seorang pendidik.', 'Konseling': 'Kemampuan ENFJ memotivasi dan memahami orang lain sangat dibutuhkan dalam konseling.', 'Komunikasi': 'Karisma dan kemampuan berbicara ENFJ menjadikan mereka komunikator yang memukau.'},
    'ENFP': {'Komunikasi': 'Semangat dan kreativitas ENFP membuat mereka mampu menyampaikan pesan dengan cara yang menarik.', 'Marketing': 'ENFP sangat pandai membangun koneksi emosional dengan orang lain — kunci sukses marketing.', 'Psikologi': 'Rasa ingin tahu ENFP tentang manusia mendorong mereka memahami perilaku dan motivasi.'},
    'ISTJ': {'Akuntansi': 'Ketelitian dan konsistensi ISTJ sangat dibutuhkan dalam dunia akuntansi yang penuh angka dan detail.', 'Hukum': 'Rasa hormat ISTJ terhadap aturan dan prosedur menjadi fondasi kuat dalam profesi hukum.', 'Administrasi': 'Kedisiplinan dan keteraturan ISTJ menjadikan mereka administrator yang handal dan terpercaya.'},
    'ISFJ': {'Keperawatan': 'Kepedulian tulus dan kesabaran ISFJ menjadikan mereka perawat yang penuh dedikasi.', 'Pendidikan': 'Sifat protektif dan sabar ISFJ sangat cocok untuk mendidik dan membimbing generasi muda.', 'Konseling': 'ISFJ memiliki kepekaan dan kehangatan yang dibutuhkan untuk mendampingi orang yang membutuhkan bantuan.'},
    'ESTJ': {'Manajemen': 'Kepemimpinan tegas dan terstruktur ESTJ menjadikan mereka manajer yang efektif dan disegani.', 'Administrasi': 'ESTJ sangat menyukai keteraturan dan sistem yang jelas — kunci sukses di dunia administrasi.', 'Hukum': 'Ketegasan dan rasa keadilan ESTJ sangat sesuai dengan tuntutan profesi hukum.'},
    'ESFJ': {'Keperawatan': 'ESFJ sangat peduli dengan kesejahteraan orang lain — kualitas utama seorang perawat profesional.', 'Pendidikan': 'Kehangatan dan kemampuan ESFJ membangun hubungan membuat mereka guru yang dicintai murid.', 'Manajemen': 'ESFJ pandai menjaga harmoni tim dan memastikan semua orang merasa dihargai.'},
    'ISTP': {'Teknik Mesin': 'Kemampuan analitis dan senang bekerja dengan tangan menjadikan ISTP insinyur mesin yang andal.', 'Teknik Elektro': 'ISTP menikmati pemecahan masalah teknis yang konkret — sangat relevan di dunia teknik elektro.', 'Fisika': 'Pendekatan praktis dan analitis ISTP cocok untuk eksplorasi fenomena fisika secara langsung.'},
    'ISFP': {'Seni Rupa': 'Kepekaan estetika dan ekspresi diri ISFP sangat cocok untuk berkarya di dunia seni visual.', 'Desain Interior': 'ISFP memiliki selera estetika tinggi dan kemampuan menciptakan ruang yang indah dan nyaman.', 'Musik': 'Ekspresi emosi yang mendalam melalui musik sangat sesuai dengan kepribadian ISFP yang artistik.'},
    'ESTP': {'Bisnis': 'ESTP adalah pengambil risiko yang berani dan adaptif — kualitas utama seorang pengusaha sukses.', 'Marketing': 'Energi dan kemampuan persuasi ESTP menjadikan mereka marketer yang dinamis dan efektif.', 'Olahraga': 'Semangat kompetitif dan fisik ESTP yang kuat sangat cocok di dunia olahraga profesional.'},
    'ESFP': {'Komunikasi': 'Kepribadian ESFP yang ekspresif dan menyenangkan menjadikan mereka komunikator yang memukau.', 'Musik': 'ESFP mencintai ekspresi diri dan perhatian — musik adalah panggung sempurna bagi mereka.', 'Olahraga': 'Semangat dan energi ESFP yang tinggi menjadikan mereka atlet yang menghibur dan berdedikasi.'},
}

# ─── LOAD MODEL & DATA ────────────────────────────────────────────────────────
model           = pickle.load(open("model_svd_numpy.pkl", "rb"))
df_content      = pickle.load(open("data_jurusan.pkl", "rb"))
cosine_sim      = pickle.load(open("cosine_sim.pkl", "rb"))
indices         = pickle.load(open("indices.pkl", "rb"))
tfidf           = pickle.load(open("tfidf_vectorizer.pkl", "rb"))
tfidf_matrix    = pickle.load(open("tfidf_matrix.pkl", "rb"))

user2idx = {uid: i for i, uid in enumerate(model['user_ids'])}
item2idx = {iid: i for i, iid in enumerate(model['item_ids'])}

df = pd.read_csv("mbti_major_dataset.csv")
df['User_ID'] = df.index + 1
p1 = df[['User_ID','MBTI_Type','Major_1','Confidence_1']].rename(columns={'Major_1':'Jurusan','Confidence_1':'Rating'})
p2 = df[['User_ID','MBTI_Type','Major_2','Confidence_2']].rename(columns={'Major_2':'Jurusan','Confidence_2':'Rating'})
p3 = df[['User_ID','MBTI_Type','Major_3','Confidence_3']].rename(columns={'Major_3':'Jurusan','Confidence_3':'Rating'})
df_long = pd.concat([p1, p2, p3], ignore_index=True)

# ─── SCHEMA ───────────────────────────────────────────────────────────────────
class RekomendasiRequest(BaseModel):
    mbti_type: str
    top_k: int = 3

# ─── HELPER ───────────────────────────────────────────────────────────────────
def predict(user_id, jurusan):
    mu    = model['global_mean']
    u_idx = user2idx.get(user_id)
    i_idx = item2idx.get(jurusan)
    if u_idx is None or i_idx is None:
        return mu
    pred = mu + model['bu'][u_idx] + model['bi'][i_idx] + model['pu'][u_idx].dot(model['qi'][i_idx])
    return float(np.clip(pred, 0.80, 1.00))

def bangun_hasil(jurusan, skor, mbti_type):
    alasan = alasan_mbti.get(mbti_type, {})
    return {
        "jurusan"  : jurusan,
        "skor"     : round(skor, 4),
        "deskripsi": deskripsi_jurusan.get(jurusan, ''),
        "alasan"   : alasan.get(jurusan, f'Jurusan ini sesuai dengan karakteristik tipe {mbti_type}.')
    }

# ─── ENDPOINT ─────────────────────────────────────────────────────────────────
@app.get("/")
def root():
    return {"status": "API Rekomendasi Jurusan MBTI aktif"}

@app.post("/rekomendasi")
def rekomendasi(req: RekomendasiRequest):
    mbti_data = df[df['MBTI_Type'] == req.mbti_type]

    # MBTI tidak ada di dataset → cold start berbasis rata-rata seluruh dataset
    if mbti_data.empty:
        jurusan_ranks = (
            df_long.groupby('Jurusan')['Rating']
            .mean()
            .sort_values(ascending=False)
            .head(req.top_k)
        )
        hasil = [bangun_hasil(j, s, req.mbti_type) for j, s in jurusan_ranks.items()]
        return {
            "mbti_type"  : req.mbti_type,
            "mode"       : "new_user",
            "rekomendasi": hasil
        }

    # Cek apakah ada user valid di model untuk MBTI ini
    user_ids_mbti = df_long[df_long['MBTI_Type'] == req.mbti_type]['User_ID'].unique()
    valid_users   = [u for u in user_ids_mbti if u in user2idx]

    if not valid_users:
        # NEW USER: cold start berbasis popularitas MBTI
        mbti_long     = df_long[df_long['MBTI_Type'] == req.mbti_type]
        jurusan_ranks = (
            mbti_long.groupby('Jurusan')['Rating']
            .mean()
            .sort_values(ascending=False)
            .head(req.top_k)
        )
        hasil = [bangun_hasil(j, s, req.mbti_type) for j, s in jurusan_ranks.items()]
        mode  = "new_user"

    else:
    # EXISTING USER: hybrid CF + CBF
        user_id = valid_users[0]

    # Gabung semua reasoning dari tipe MBTI ini sebagai representasi konten
        mbti_reasonings = []
        for col in ['Reasoning_1', 'Reasoning_2', 'Reasoning_3']:
            val = df[df['MBTI_Type'] == req.mbti_type][col].values[0]
            if pd.notna(val):
                mbti_reasonings.append(str(val))

        gabungan = ' '.join(mbti_reasonings)
        vec_mbti = tfidf.transform([gabungan])
        sim_scores_arr = cosine_similarity(vec_mbti, tfidf_matrix)[0]
        sim_scores = list(enumerate(sim_scores_arr))

        all_jurusan = df_content['Jurusan'].tolist()

        candidates = []
        for i, jurusan in enumerate(all_jurusan):
            svd_score     = predict(user_id, jurusan)
            content_score = sim_scores[i][1]
            skor_akhir    = (svd_score * 0.7) + (content_score * 0.3)
            candidates.append((jurusan, skor_akhir))

        candidates.sort(key=lambda x: x[1], reverse=True)
        hasil = [bangun_hasil(j, s, req.mbti_type) for j, s in candidates[:req.top_k]]
        mode  = "existing_user"

    return {
        "mbti_type"   : req.mbti_type,
        "mode"        : mode,
        "rekomendasi" : hasil
    }