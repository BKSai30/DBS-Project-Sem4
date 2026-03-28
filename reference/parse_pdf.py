import pypdf
reader = pypdf.PdfReader('24BAI1197_DA1.pdf')
text = ""
for i in range(len(reader.pages)):
    text += reader.pages[i].extract_text()
with open('pdf_text.txt', 'w') as f:
    f.write(text)
