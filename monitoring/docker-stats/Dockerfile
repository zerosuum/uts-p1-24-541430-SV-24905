FROM python:3.12.12-alpine

ENV PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1

RUN addgroup -S stats && adduser -S -G stats stats
WORKDIR /app
COPY exporter.py ./exporter.py

USER stats
EXPOSE 9102
CMD ["python", "-u", "exporter.py"]
