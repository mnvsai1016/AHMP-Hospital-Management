FROM node:24-bookworm-slim
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --omit=dev
COPY --chown=node:node server/ ./server/
COPY --chown=node:node hospital/ ./hospital/
ENV NODE_ENV=production
ENV PORT=8000
USER node
EXPOSE 8000
CMD ["node", "server/index.js"]
